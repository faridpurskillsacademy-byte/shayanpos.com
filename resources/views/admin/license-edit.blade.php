@extends('admin.layout')
@section('admin')<h1>লাইসেন্স সম্পাদনা</h1>
<p class="report-sub">{{ $license->client?->shop_name }} · কী: {{ $license->key_prefix }}… (কী বদলাতে Regenerate ব্যবহার করুন)</p>
<form method="post" action="/admin/licenses/{{ $license->id }}" class="form grid-form">@csrf
<label>ডোমেইন *<input name="domain" required value="{{ old('domain',$license->domain) }}"><small>লাইসেন্স এই ডোমেইনেই চলবে</small></label>
<label>প্রোডাক্ট<select name="product">
<option value="pos" @selected($license->product==='pos')>শুধু POS</option>
<option value="pos_website" @selected($license->product==='pos_website')>POS + ওয়েবসাইট</option></select></label>
<label>ধরন<select name="type">
<option value="lifetime" @selected($license->type==='lifetime')>এককালীন</option>
<option value="monthly" @selected($license->type==='monthly')>মাসিক</option></select></label>
<label>আউটলেট সীমা *<input type="number" name="outlet_limit" min="1" max="100" required value="{{ old('outlet_limit',$license->outlet_limit) }}"></label>
<label>স্ট্যাটাস<select name="status">
@foreach(['active'=>'সক্রিয়','suspended'=>'স্থগিত','expired'=>'মেয়াদ শেষ','revoked'=>'বাতিল (revoked)'] as $v=>$l)
<option value="{{ $v }}" @selected($license->status===$v)>{{ $l }}</option>@endforeach</select></label>
<label>শুরু<input type="date" name="starts_at" value="{{ $license->starts_at?->format('Y-m-d') }}"></label>
<label>মেয়াদ শেষ (মাসিক হলে)<input type="date" name="expires_at" value="{{ $license->expires_at?->format('Y-m-d') }}"></label>
<div class="actions"><button class="btn">💾 সেভ করুন</button><a class="btn ghost" href="/admin/licenses">ফিরে যান</a></div>
</form>@endsection
