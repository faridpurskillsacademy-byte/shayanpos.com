<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SupportTicket extends Model {
 protected $fillable=['client_id','user_id','subject','message','status']; public function client(){return $this->belongsTo(Client::class);}
}
