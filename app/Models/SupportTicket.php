<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SupportTicket extends Model {
    protected $fillable = ['client_id','user_id','subject','message','status','priority','category','last_reply_at','closed_at'];
    protected $casts = ['last_reply_at' => 'datetime', 'closed_at' => 'datetime'];
    public function client() { return $this->belongsTo(Client::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function replies() { return $this->hasMany(SupportTicketReply::class)->oldest(); }
    public function attachments() { return $this->hasMany(SupportTicketAttachment::class)->oldest(); }
    public function initialAttachments() { return $this->hasMany(SupportTicketAttachment::class)->whereNull('support_ticket_reply_id')->oldest(); }
}
