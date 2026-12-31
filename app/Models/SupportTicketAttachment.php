<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SupportTicketAttachment extends Model {
    protected $fillable = ['support_ticket_id','support_ticket_reply_id','user_id','original_name','stored_path','mime_type','size'];
    public function ticket() { return $this->belongsTo(SupportTicket::class, 'support_ticket_id'); }
    public function reply() { return $this->belongsTo(SupportTicketReply::class, 'support_ticket_reply_id'); }
    public function user() { return $this->belongsTo(User::class); }
    public function humanSize(): string {
        $b = (int) $this->size;
        return $b >= 1048576 ? round($b/1048576,1).' MB' : max(1,round($b/1024)).' KB';
    }
}
