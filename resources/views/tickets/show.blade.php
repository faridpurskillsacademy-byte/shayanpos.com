@extends($isAdmin ? 'admin.layout' : 'layouts.panel')
@section('title','টিকিট #'.$ticket->id.' — ShayanPOS')
@section($isAdmin ? 'admin' : 'content')
<section>
<p><a href="{{ $isAdmin ? '/admin/tickets' : '/client/tickets' }}">← সব টিকিট</a></p>
<h1>🎫 #{{ $ticket->id }} · {{ $ticket->subject }}</h1>

{{-- উপরে সামারি --}}
<div class="card ticket-meta ticket-summary">
<div><small>স্ট্যাটাস</small><span class="pill ticket-{{ $ticket->status }}">{{ \App\Support\Tickets::statusLabel($ticket->status) }}</span></div>
<div><small>গুরুত্ব</small><span class="pill prio-{{ $ticket->priority ?? 'normal' }}">{{ \App\Support\Tickets::priorityLabel($ticket->priority) }}</span></div>
<div><small>ধরন</small><b>{{ \App\Support\Tickets::categoryLabel($ticket->category) }}</b></div>
<div><small>ক্লায়েন্ট</small><b>{{ $ticket->client?->shop_name ?? $ticket->user?->name ?? '—' }}</b>
@if($isAdmin && $ticket->client)<small>{{ $ticket->client->owner_name }} · {{ $ticket->client->phone }} · {{ $ticket->client->domain }}</small>@endif</div>
<div><small>খোলা হয়েছে</small><b>{{ $ticket->created_at?->format('d M Y, h:i A') }}</b></div>
</div>

<div class="ticket-layout">
{{-- বামে মেসেজ + উত্তর বক্স --}}
<div class="ticket-main">
<div class="ticket-thread">
<div class="ticket-msg client">
<div class="ticket-msg-head"><b>{{ $ticket->client?->owner_name ?? $ticket->user?->name ?? 'ক্লায়েন্ট' }}</b><small>{{ $ticket->created_at?->diffForHumans() }}</small></div>
<p>{{ $ticket->message }}</p>
@include('tickets._attachments',['items'=>$ticket->initialAttachments])
</div>
@foreach($ticket->replies as $r)
<div class="ticket-msg {{ $r->is_admin ? 'admin' : 'client' }}">
<div class="ticket-msg-head"><b>{{ $r->is_admin ? 'ShayanPOS সাপোর্ট' : ($r->user?->name ?? 'ক্লায়েন্ট') }}</b><small>{{ $r->created_at?->diffForHumans() }}</small></div>
<p>{{ $r->message }}</p>
@include('tickets._attachments',['items'=>$r->attachments])
@if($r->is_admin)
<div class="reply-rating">
@if($isAdmin)
<span class="stars">@for($i=1;$i<=5;$i++)<span class="{{ $r->rating && $i<=$r->rating ? 'star-on' : 'star-off' }}">★</span>@endfor</span>
<small>{{ $r->rating ? 'ক্লায়েন্টের রেটিং: '.$r->rating.'/৫' : 'ক্লায়েন্ট এখনো রেটিং দেননি' }}</small>
@else
<form method="post" action="/client/tickets/{{ $ticket->id }}/replies/{{ $r->id }}/rate" class="stars-form">@csrf
@for($i=1;$i<=5;$i++)<button name="rating" value="{{ $i }}" title="{{ $i }} স্টার" class="{{ $r->rating && $i<=$r->rating ? 'star-on' : 'star-off' }}">★</button>@endfor
<small>{{ $r->rating ? 'আপনার রেটিং: '.$r->rating.'/৫ — বদলাতে আবার ক্লিক করুন' : 'এই উত্তরটি কেমন লাগলো? স্টার দিন' }}</small>
</form>
@endif
</div>
@endif
</div>
@endforeach
</div>

@if($ticket->status === 'closed')
<div class="alert">এই টিকিটটি বন্ধ। নতুন করে উত্তর দিলে আবার খুলে যাবে।</div>
@endif

<form method="post" enctype="multipart/form-data" action="{{ $isAdmin ? '/admin/tickets/'.$ticket->id.'/reply' : '/client/tickets/'.$ticket->id.'/reply' }}" class="form">@csrf
<h2>উত্তর দিন (Reply)</h2>
<div class="grid-form" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px">
<label>নাম<input value="{{ auth()->user()->name }}" readonly></label>
<label>ইমেইল<input value="{{ auth()->user()->email }}" readonly></label>
</div>
<label>{{ $isAdmin ? 'ক্লায়েন্টকে উত্তর দিন *' : 'আপনার উত্তর *' }}
<textarea name="message" rows="5" required maxlength="5000" placeholder="{{ $isAdmin ? 'সমাধান বা পরের ধাপ লিখুন…' : 'আরও কিছু জানাতে চাইলে লিখুন…' }}"></textarea></label>
@include('tickets._attach-input')
<div class="actions"><button class="btn">উত্তর পাঠান (Submit)</button>
<a class="btn ghost" href="{{ $isAdmin ? '/admin/tickets' : '/client/tickets' }}">বাতিল (Cancel)</a></div>
@if($isAdmin)<small>উত্তর দিলে স্ট্যাটাস “উত্তর দেওয়া হয়েছে” হবে এবং ক্লায়েন্টের ইমেইলে উত্তর যাবে (ইমেইল থাকলে)।</small>@endif
</form>
</div>

{{-- ডানে স্ট্যাটাস / গুরুত্ব / ধরন --}}
<aside class="card ticket-side">
<h2>টিকিটের তথ্য</h2>
<div class="ticket-side-row"><small>স্ট্যাটাস</small><span class="pill ticket-{{ $ticket->status }}">{{ \App\Support\Tickets::statusLabel($ticket->status) }}</span></div>
<div class="ticket-side-row"><small>গুরুত্ব</small><span class="pill prio-{{ $ticket->priority ?? 'normal' }}">{{ \App\Support\Tickets::priorityLabel($ticket->priority) }}</span></div>
<div class="ticket-side-row"><small>ধরন</small><b>{{ \App\Support\Tickets::categoryLabel($ticket->category) }}</b></div>
<div class="ticket-side-row"><small>ক্লায়েন্ট</small><b>{{ $ticket->client?->shop_name ?? $ticket->user?->name ?? '—' }}</b>
@if($isAdmin && $ticket->client)<small>{{ $ticket->client->owner_name }} · {{ $ticket->client->phone }} · {{ $ticket->client->domain }}</small>@endif</div>
<div class="ticket-side-row"><small>খোলা হয়েছে</small><b>{{ $ticket->created_at?->format('d M Y, h:i A') }}</b></div>
<div class="ticket-side-row"><small>সর্বশেষ আপডেট</small><b>{{ $ticket->updated_at?->diffForHumans() }}</b></div>
<div class="ticket-side-row"><small>মোট উত্তর</small><b>{{ $ticket->replies->count() }}টি</b></div>

@if($isAdmin)
<form method="post" action="/admin/tickets/{{ $ticket->id }}/status" class="ticket-status-form">@csrf
<label>স্ট্যাটাস বদলান<select name="status">@foreach(\App\Support\Tickets::statuses() as $v=>$l)<option value="{{ $v }}" @selected($ticket->status===$v)>{{ $l }}</option>@endforeach</select></label>
<label>গুরুত্ব বদলান<select name="priority">@foreach(\App\Support\Tickets::priorities() as $v=>$l)<option value="{{ $v }}" @selected(($ticket->priority ?? 'normal')===$v)>{{ $l }}</option>@endforeach</select></label>
<label>ধরন বদলান<select name="category">@foreach(\App\Support\Tickets::categories() as $v=>$l)<option value="{{ $v }}" @selected(($ticket->category ?? 'general')===$v)>{{ $l }}</option>@endforeach</select></label>
<button class="btn">আপডেট করুন</button>
</form>
@else
<form method="post" action="/client/tickets/{{ $ticket->id }}/status" class="ticket-status-form">@csrf
@if($ticket->status === 'closed')
<input type="hidden" name="status" value="open"><button class="btn ghost">টিকিট আবার খুলুন</button>
@else
<input type="hidden" name="status" value="closed"><button class="btn ghost">সমাধান হয়েছে — টিকিট বন্ধ করুন</button>
@endif
</form>
@endif
</aside>
</div>
</section>
@endsection
