@extends($isAdmin ? 'admin.layout' : 'layouts.panel')
@section('title','টিকিট #'.$ticket->id.' — ShayanPOS')
@section($isAdmin ? 'admin' : 'content')
<section>
<p><a href="{{ $isAdmin ? '/admin/tickets' : '/client/tickets' }}">← সব টিকিট</a></p>
<h1>🎫 #{{ $ticket->id }} · {{ $ticket->subject }}</h1>
<div class="card ticket-meta">
<div><small>স্ট্যাটাস</small><span class="pill ticket-{{ $ticket->status }}">{{ \App\Support\Tickets::statusLabel($ticket->status) }}</span></div>
<div><small>গুরুত্ব</small><span class="pill prio-{{ $ticket->priority ?? 'normal' }}">{{ \App\Support\Tickets::priorityLabel($ticket->priority) }}</span></div>
<div><small>ধরন</small><b>{{ \App\Support\Tickets::categoryLabel($ticket->category) }}</b></div>
<div><small>ক্লায়েন্ট</small><b>{{ $ticket->client?->shop_name ?? $ticket->user?->name ?? '—' }}</b>
@if($isAdmin && $ticket->client)<small>{{ $ticket->client->owner_name }} · {{ $ticket->client->phone }} · {{ $ticket->client->domain }}</small>@endif</div>
<div><small>খোলা হয়েছে</small><b>{{ $ticket->created_at?->format('d M Y, h:i A') }}</b></div>
</div>

<div class="ticket-thread">
<div class="ticket-msg client">
<div class="ticket-msg-head"><b>{{ $ticket->client?->owner_name ?? $ticket->user?->name ?? 'ক্লায়েন্ট' }}</b><small>{{ $ticket->created_at?->diffForHumans() }}</small></div>
<p>{{ $ticket->message }}</p>
</div>
@foreach($ticket->replies as $r)
<div class="ticket-msg {{ $r->is_admin ? 'admin' : 'client' }}">
<div class="ticket-msg-head"><b>{{ $r->is_admin ? 'ShayanPOS সাপোর্ট' : ($r->user?->name ?? 'ক্লায়েন্ট') }}</b><small>{{ $r->created_at?->diffForHumans() }}</small></div>
<p>{{ $r->message }}</p>
</div>
@endforeach
</div>

@if($ticket->status === 'closed')
<div class="alert">এই টিকিটটি বন্ধ। নতুন করে উত্তর দিলে আবার খুলে যাবে।</div>
@endif

<form method="post" action="{{ $isAdmin ? '/admin/tickets/'.$ticket->id.'/reply' : '/client/tickets/'.$ticket->id.'/reply' }}" class="form">@csrf
<label>{{ $isAdmin ? 'ক্লায়েন্টকে উত্তর দিন *' : 'আপনার উত্তর *' }}
<textarea name="message" rows="4" required maxlength="5000" placeholder="{{ $isAdmin ? 'সমাধান বা পরের ধাপ লিখুন…' : 'আরও কিছু জানাতে চাইলে লিখুন…' }}"></textarea></label>
<button class="btn">{{ $isAdmin ? 'উত্তর পাঠান' : 'উত্তর পাঠান' }}</button>
@if($isAdmin)<small>উত্তর দিলে স্ট্যাটাস “উত্তর দেওয়া হয়েছে” হবে এবং ক্লায়েন্টের ইমেইলে উত্তর যাবে (ইমেইল থাকলে)।</small>@endif
</form>

@if($isAdmin)
<form method="post" action="/admin/tickets/{{ $ticket->id }}/status" class="form grid-form">@csrf
<label>স্ট্যাটাস<select name="status">@foreach(\App\Support\Tickets::statuses() as $v=>$l)<option value="{{ $v }}" @selected($ticket->status===$v)>{{ $l }}</option>@endforeach</select></label>
<label>গুরুত্ব<select name="priority">@foreach(\App\Support\Tickets::priorities() as $v=>$l)<option value="{{ $v }}" @selected(($ticket->priority ?? 'normal')===$v)>{{ $l }}</option>@endforeach</select></label>
<label>ধরন<select name="category">@foreach(\App\Support\Tickets::categories() as $v=>$l)<option value="{{ $v }}" @selected(($ticket->category ?? 'general')===$v)>{{ $l }}</option>@endforeach</select></label>
<button class="btn ghost">আপডেট করুন</button>
</form>
@else
<form method="post" action="/client/tickets/{{ $ticket->id }}/status" class="actions">@csrf
@if($ticket->status === 'closed')
<input type="hidden" name="status" value="open"><button class="btn ghost">টিকিট আবার খুলুন</button>
@else
<input type="hidden" name="status" value="closed"><button class="btn ghost">সমাধান হয়েছে — টিকিট বন্ধ করুন</button>
@endif
</form>
@endif
</section>
@endsection
