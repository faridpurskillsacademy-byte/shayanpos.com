@if($items->count())
<div class="ticket-attachments">
@foreach($items as $a)
<a class="attach-chip" href="{{ ($isAdmin ? '/admin' : '/client').'/tickets/'.$ticket->id.'/attachments/'.$a->id }}">📎 {{ $a->original_name }} <small>({{ $a->humanSize() }})</small></a>
@endforeach
</div>
@endif
