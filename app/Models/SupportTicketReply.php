<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SupportTicketReply extends Model {
    protected $fillable = ['support_ticket_id','user_id','message','is_admin','rating','rated_at'];
    protected $casts = ['is_admin' => 'boolean', 'rating' => 'integer', 'rated_at' => 'datetime'];
    public function ticket() { return $this->belongsTo(SupportTicket::class, 'support_ticket_id'); }
    public function user() { return $this->belongsTo(User::class); }
    public function attachments() { return $this->hasMany(SupportTicketAttachment::class, 'support_ticket_reply_id')->oldest(); }
}
