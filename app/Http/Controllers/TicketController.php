<?php
namespace App\Http\Controllers;
use App\Models\{Client, SupportTicket, SupportTicketAttachment, SupportTicketReply};
use App\Support\Tickets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Log, Mail, Storage};

/** Support tickets: admin menu/list/reply/status + client nijer ticket. */
class TicketController extends Controller {
    // ---------- Admin ----------
    public function adminIndex(Request $request) {
        Tickets::ensureSchema();
        $q = SupportTicket::with(['client','user'])->withCount('replies');
        if ($s = $request->query('status')) $q->where('status', $s);
        if ($p = $request->query('priority')) $q->where('priority', $p);
        if ($c = $request->query('category')) $q->where('category', $c);
        if ($search = trim((string) $request->query('q'))) {
            $q->where(function ($w) use ($search) {
                $w->where('subject','like',"%$search%")->orWhere('message','like',"%$search%")
                  ->orWhereHas('client', fn ($x) => $x->where('shop_name','like',"%$search%")
                      ->orWhere('owner_name','like',"%$search%")->orWhere('phone','like',"%$search%")
                      ->orWhere('domain','like',"%$search%"));
            });
        }
        $tickets = $q->orderByRaw("CASE status WHEN 'open' THEN 0 WHEN 'answered' THEN 1 ELSE 2 END")
            ->orderByRaw("CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 WHEN 'normal' THEN 2 ELSE 3 END")
            ->latest('updated_at')->paginate(25)->withQueryString();
        return view('admin.tickets', [
            'tickets' => $tickets,
            'counts' => [
                'open' => SupportTicket::where('status','open')->count(),
                'answered' => SupportTicket::where('status','answered')->count(),
                'closed' => SupportTicket::where('status','closed')->count(),
                'urgent' => SupportTicket::whereIn('status',['open','answered'])->where('priority','urgent')->count(),
            ],
            'clients' => Client::orderBy('shop_name')->get(),
            'filters' => $request->only(['q','status','priority','category']),
        ]);
    }
    public function adminStore(Request $request) {
        Tickets::ensureSchema();
        $data = $request->validate([
            'client_id'=>'required|exists:clients,id','subject'=>'required|string|max:200',
            'message'=>'required|string|max:5000',
            'priority'=>'required|in:low,normal,high,urgent',
            'category'=>'required|in:general,billing,license,technical,website,training',
        ] + Tickets::attachmentRules());
        $client = Client::findOrFail($data['client_id']);
        unset($data['attachments']);
        $ticket = SupportTicket::create($data + ['user_id'=>$client->user_id,'status'=>'open','last_reply_at'=>now()]);
        Tickets::storeAttachments($request, $ticket);
        return redirect('/admin/tickets/'.$ticket->id)->with('success','টিকিট তৈরি হয়েছে #'.$ticket->id.' — '.$client->shop_name);
    }
    public function adminShow(SupportTicket $ticket) {
        Tickets::ensureSchema();
        return view('tickets.show', ['ticket'=>$ticket->load(['client','user','initialAttachments','replies.user','replies.attachments']), 'isAdmin'=>true]);
    }
    public function adminReply(Request $request, SupportTicket $ticket) {
        Tickets::ensureSchema();
        $data = $request->validate(['message'=>'required|string|max:5000'] + Tickets::attachmentRules());
        $reply = $ticket->replies()->create(['user_id'=>auth()->id(),'message'=>$data['message'],'is_admin'=>true]);
        Tickets::storeAttachments($request, $ticket, $reply);
        $ticket->update(['status'=>'answered','last_reply_at'=>now(),'closed_at'=>null]);
        $msg = 'উত্তর পাঠানো হয়েছে। টিকিট এখন “উত্তর দেওয়া হয়েছে”।';
        $email = $ticket->client?->email ?: $ticket->user?->email;
        if ($email) {
            try {
                Mail::raw("আসসালামু আলাইকুম,\n\nআপনার সাপোর্ট টিকিট #{$ticket->id} ({$ticket->subject})-এ উত্তর দেওয়া হয়েছে:\n\n{$data['message']}\n\nআরও কিছু জানার থাকলে ক্লায়েন্ট প্যানেলে লগইন করে টিকিটে উত্তর দিন: ".url('/client/tickets/'.$ticket->id)."\n\n— ShayanPOS সাপোর্ট",
                    fn ($m) => $m->to($email)->subject('ShayanPOS সাপোর্ট টিকিট #'.$ticket->id.' — উত্তর'));
                $msg .= ' ক্লায়েন্টকে ইমেইলও পাঠানো হয়েছে।';
            } catch (\Throwable $e) {
                Log::error('Ticket reply mail failed', ['ticket'=>$ticket->id,'error'=>$e->getMessage()]);
                $msg .= ' ⚠️ ইমেইল যায়নি — SMTP সেটিং চেক করুন।';
            }
        }
        return back()->with('success', $msg);
    }
    public function adminStatus(Request $request, SupportTicket $ticket) {
        Tickets::ensureSchema();
        $data = $request->validate([
            'status'=>'required|in:open,answered,closed',
            'priority'=>'nullable|in:low,normal,high,urgent',
            'category'=>'nullable|in:general,billing,license,technical,website,training',
        ]);
        $ticket->update(array_filter($data, fn ($v) => $v !== null)
            + ['closed_at' => $data['status'] === 'closed' ? now() : null]);
        return back()->with('success','টিকিট আপডেট হয়েছে — '.Tickets::statusLabel($ticket->status).'।');
    }
    public function adminEdit(SupportTicket $ticket) {
        Tickets::ensureSchema();
        return view('admin.ticket-edit', ['ticket'=>$ticket->load(['client','user']),
            'clients'=>Client::orderBy('shop_name')->get()]);
    }
    public function adminUpdate(Request $request, SupportTicket $ticket) {
        Tickets::ensureSchema();
        $data = $request->validate([
            'client_id'=>'nullable|exists:clients,id','subject'=>'required|string|max:200',
            'message'=>'required|string|max:5000',
            'priority'=>'required|in:low,normal,high,urgent',
            'category'=>'required|in:general,billing,license,technical,website,training',
            'status'=>'required|in:open,answered,closed',
        ]);
        $data['closed_at'] = $data['status'] === 'closed' ? ($ticket->closed_at ?? now()) : null;
        $ticket->update($data);
        return redirect('/admin/tickets')->with('success','টিকিট আপডেট হয়েছে #'.$ticket->id.' — '.$ticket->subject);
    }
    public function adminDestroy(SupportTicket $ticket) {
        Tickets::ensureSchema();
        $id = $ticket->id; Tickets::deleteAttachmentFiles($ticket->load('attachments')); $ticket->delete(); // replies/attachments FK cascade
        return redirect('/admin/tickets')->with('success','টিকিট মুছে ফেলা হয়েছে #'.$id.' — সব উত্তরও মুছে গেছে।');
    }
    // ---------- Client ----------
    private function client(): ?Client { return Client::where('user_id', auth()->id())->first(); }
    public function clientIndex() {
        Tickets::ensureSchema();
        $client = $this->client();
        $tickets = SupportTicket::where(fn ($w) => $w->where('user_id', auth()->id())
                ->when($client, fn ($x) => $x->orWhere('client_id', $client->id)))
            ->withCount('replies')->latest('updated_at')->paginate(25);
        return view('client.tickets', ['tickets'=>$tickets, 'client'=>$client]);
    }
    public function clientStore(Request $request) {
        Tickets::ensureSchema();
        $data = $request->validate([
            'subject'=>'required|string|max:200','message'=>'required|string|max:5000',
            'priority'=>'nullable|in:low,normal,high,urgent',
            'category'=>'nullable|in:general,billing,license,technical,website,training',
        ] + Tickets::attachmentRules());
        unset($data['attachments']);
        $ticket = SupportTicket::create($data + [
            'client_id'=>$this->client()?->id,'user_id'=>auth()->id(),'status'=>'open',
            'priority'=>$data['priority'] ?? 'normal','category'=>$data['category'] ?? 'general',
            'last_reply_at'=>now()]);
        Tickets::storeAttachments($request, $ticket);
        return redirect('/client/tickets/'.$ticket->id)->with('success','সাপোর্ট টিকিট পাঠানো হয়েছে #'.$ticket->id.'। আমরা উত্তর দিলে এখানেই দেখতে পাবেন।');
    }
    private function ownTicket(SupportTicket $ticket): SupportTicket {
        $client = $this->client();
        abort_unless($ticket->user_id === auth()->id() || ($client && $ticket->client_id === $client->id), 403);
        return $ticket;
    }
    public function clientShow(SupportTicket $ticket) {
        Tickets::ensureSchema();
        return view('tickets.show', ['ticket'=>$this->ownTicket($ticket)->load(['client','user','initialAttachments','replies.user','replies.attachments']), 'isAdmin'=>false]);
    }
    public function clientReply(Request $request, SupportTicket $ticket) {
        Tickets::ensureSchema(); $this->ownTicket($ticket);
        $data = $request->validate(['message'=>'required|string|max:5000'] + Tickets::attachmentRules());
        $reply = $ticket->replies()->create(['user_id'=>auth()->id(),'message'=>$data['message'],'is_admin'=>false]);
        Tickets::storeAttachments($request, $ticket, $reply);
        $ticket->update(['status'=>'open','last_reply_at'=>now(),'closed_at'=>null]);
        return back()->with('success','আপনার উত্তর পাঠানো হয়েছে।');
    }
    public function clientStatus(Request $request, SupportTicket $ticket) {
        Tickets::ensureSchema(); $this->ownTicket($ticket);
        $data = $request->validate(['status'=>'required|in:open,closed']);
        $ticket->update(['status'=>$data['status'],'closed_at'=>$data['status']==='closed' ? now() : null]);
        return back()->with('success', $data['status']==='closed' ? 'টিকিট বন্ধ করা হয়েছে।' : 'টিকিট আবার খোলা হয়েছে।');
    }

    // ---------- Attachment download + reply rating (WHMCS style) ----------
    private function download(SupportTicket $ticket, SupportTicketAttachment $attachment) {
        abort_unless($attachment->support_ticket_id === $ticket->id, 404);
        abort_unless(Storage::disk('local')->exists($attachment->stored_path), 404);
        return Storage::disk('local')->download($attachment->stored_path, $attachment->original_name);
    }
    public function adminDownload(SupportTicket $ticket, SupportTicketAttachment $attachment) {
        Tickets::ensureSchema(); return $this->download($ticket, $attachment);
    }
    public function clientDownload(SupportTicket $ticket, SupportTicketAttachment $attachment) {
        Tickets::ensureSchema(); $this->ownTicket($ticket); return $this->download($ticket, $attachment);
    }
    /** Client admin-er uttore 1-5 star rating dey (WHMCS-er moto proti operator reply-te). */
    public function clientRate(Request $request, SupportTicket $ticket, SupportTicketReply $reply) {
        Tickets::ensureSchema(); $this->ownTicket($ticket);
        abort_unless($reply->support_ticket_id === $ticket->id && $reply->is_admin, 404);
        $data = $request->validate(['rating'=>'required|integer|min:1|max:5']);
        $reply->update(['rating'=>$data['rating'],'rated_at'=>now()]);
        return back()->with('success','ধন্যবাদ! উত্তরে '.$data['rating'].' স্টার রেটিং দেওয়া হয়েছে।');
    }
}
