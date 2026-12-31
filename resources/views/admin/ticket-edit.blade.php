@extends('admin.layout')
@section('title','টিকিট সম্পাদনা — ShayanPOS')
@section('admin')<h1>টিকিট সম্পাদনা #{{ $ticket->id }}</h1>
<form method="post" action="/admin/tickets/{{ $ticket->id }}" class="form grid-form">@csrf
<label>ক্লায়েন্ট<select name="client_id"><option value="">— ক্লায়েন্ট নেই —</option>
@foreach($clients as $c)<option value="{{ $c->id }}" @selected($ticket->client_id===$c->id)>{{ $c->shop_name }} ({{ $c->domain }})</option>@endforeach</select></label>
<label>বিষয় *<input name="subject" required maxlength="200" value="{{ old('subject',$ticket->subject) }}"></label>
<label>ধরন<select name="category">@foreach(\App\Support\Tickets::categories() as $v=>$l)
<option value="{{ $v }}" @selected($ticket->category===$v)>{{ $l }}</option>@endforeach</select></label>
<label>গুরুত্ব<select name="priority">@foreach(\App\Support\Tickets::priorities() as $v=>$l)
<option value="{{ $v }}" @selected(($ticket->priority ?? 'normal')===$v)>{{ $l }}</option>@endforeach</select></label>
<label>স্ট্যাটাস<select name="status">@foreach(\App\Support\Tickets::statuses() as $v=>$l)
<option value="{{ $v }}" @selected($ticket->status===$v)>{{ $l }}</option>@endforeach</select></label>
<label style="grid-column:1/-1">বার্তা *<textarea name="message" rows="4" required maxlength="5000">{{ old('message',$ticket->message) }}</textarea></label>
<div class="actions"><button class="btn">💾 সেভ করুন</button><a class="btn ghost" href="/admin/tickets">ফিরে যান</a></div>
</form>@endsection
