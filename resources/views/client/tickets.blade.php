@extends('layouts.panel')
@section('heading','সাপোর্ট টিকিট')
@section('title','সাপোর্ট টিকিট — ShayanPOS')
@section('content')
<section>
<h1>🎫 সাপোর্ট টিকিট</h1>
<p class="report-sub">সমস্যা লিখে পাঠান — উত্তর এখানেই পাবেন, ইমেইলেও যাবে।</p>
<form method="post" enctype="multipart/form-data" action="/client/tickets" class="form grid-form">@csrf
<label>বিষয় *<input name="subject" required maxlength="200" placeholder="যেমন: স্টক মিলছে না"></label>
<label>ধরন<select name="category">@foreach(\App\Support\Tickets::categories() as $v=>$l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select></label>
<label>গুরুত্ব<select name="priority">@foreach(\App\Support\Tickets::priorities() as $v=>$l)<option value="{{ $v }}" @selected($v==='normal')>{{ $l }}</option>@endforeach</select></label>
<label style="grid-column:1/-1">বার্তা *<textarea name="message" rows="4" required maxlength="5000" placeholder="সমস্যাটা বিস্তারিত লিখুন…"></textarea></label>
<div style="grid-column:1/-1">@include('tickets._attach-input')</div>
<button class="btn">টিকিট পাঠান</button>
</form>
<h2>আমার টিকিট</h2>
<div class="tablewrap"><table>
<tr><th>টিকিট</th><th>ধরন</th><th>গুরুত্ব</th><th>স্ট্যাটাস</th><th>উত্তর</th><th>শেষ আপডেট</th><th>অ্যাকশন</th></tr>
@forelse($tickets as $t)
<tr>
<td style="white-space:normal;min-width:220px"><b>#{{ $t->id }} · {{ $t->subject }}</b></td>
<td>{{ \App\Support\Tickets::categoryLabel($t->category) }}</td>
<td><span class="pill prio-{{ $t->priority ?? 'normal' }}">{{ \App\Support\Tickets::priorityLabel($t->priority) }}</span></td>
<td><span class="pill ticket-{{ $t->status }}">{{ \App\Support\Tickets::statusLabel($t->status) }}</span></td>
<td>{{ $t->replies_count }}</td>
<td>{{ $t->updated_at?->diffForHumans() }}</td>
<td><a class="btn small" href="/client/tickets/{{ $t->id }}">দেখুন</a></td>
</tr>
@empty<tr><td colspan="7">এখনো কোনো টিকিট নেই। উপরের ফর্মে সমস্যা লিখে পাঠান।</td></tr>@endforelse
</table></div>
{{ $tickets->links() }}
</section>
@endsection
