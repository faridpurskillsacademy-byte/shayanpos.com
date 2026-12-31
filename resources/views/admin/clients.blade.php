@extends('admin.layout')
@section('admin')<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
<h1 style="margin:0">ক্লায়েন্ট</h1>
<button type="button" class="btn" id="toggleClientForm" aria-expanded="false" aria-controls="newClientForm">＋ নতুন ক্লায়েন্ট যোগ করুন</button>
</div>
<p class="report-sub">মোট {{ $clients->total() }}টি ক্লায়েন্ট — নতুন ক্লায়েন্ট যোগ করতে উপরের বাটনে ক্লিক করুন।</p>
@include('admin._clients_table'){{ $clients->links() }}
<section id="newClientForm" hidden>
<h2>নতুন ক্লায়েন্ট</h2>
@if($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
<form method="post" action="/admin/clients" class="form grid-form">@csrf
<label>দোকানের নাম *<input name="shop_name" required value="{{ old('shop_name') }}"></label>
<label>মালিকের নাম *<input name="owner_name" required value="{{ old('owner_name') }}"></label>
<label>মোবাইল *<input name="phone" required value="{{ old('phone') }}"></label>
<label>ইমেইল<input type="email" name="email" value="{{ old('email') }}"></label>
<label>ডোমেইন *<input name="domain" required placeholder="shopname.com" value="{{ old('domain') }}"></label>
<label>প্রোডাক্ট<select name="product"><option value="pos" @selected(old('product')==='pos')>শুধু POS</option><option value="pos_website" @selected(old('product')==='pos_website')>POS + ওয়েবসাইট</option></select></label>
<label>মডেল<select name="billing_model"><option value="lifetime" @selected(old('billing_model')==='lifetime')>এককালীন</option><option value="monthly" @selected(old('billing_model')==='monthly')>মাসিক</option></select></label>
<label>স্ট্যাটাস<select name="status">@foreach(['pending'=>'Pending','active'=>'Active','suspended'=>'Suspended','cancelled'=>'Cancelled'] as $v=>$t)<option value="{{ $v }}" @selected(old('status')===$v)>{{ $t }}</option>@endforeach</select></label>
<label>হোস্টিং প্রোভাইডার<input name="hosting_provider" placeholder="Faridpur Web Host" value="{{ old('hosting_provider') }}"></label>
<button class="btn">ক্লায়েন্ট যোগ করুন</button></form>
</section>
<script>
(function(){var btn=document.getElementById('toggleClientForm'),box=document.getElementById('newClientForm');
function setOpen(open){box.hidden=!open;btn.setAttribute('aria-expanded',open?'true':'false');btn.textContent=open?'✕ ফর্ম বন্ধ করুন':'＋ নতুন ক্লায়েন্ট যোগ করুন';}
btn.addEventListener('click',function(){var open=box.hidden;setOpen(open);if(open)box.scrollIntoView({behavior:'smooth',block:'start'});});
@if($errors->any() || request()->query('new'))setOpen(true);@endif
})();
</script>
@endsection
