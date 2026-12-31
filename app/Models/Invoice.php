<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Invoice extends Model {
 protected $fillable=['client_id','number','title','subtotal','discount_type','discount_value','discount_amount','discount_reason','total','advance_amount','notes','due_date','status'];
 protected $casts=['due_date'=>'date'];
 public function client(){return $this->belongsTo(Client::class);} public function items(){return $this->hasMany(InvoiceItem::class);} public function payments(){return $this->hasMany(Payment::class);}
 public function paidAmount(): int { return (int)$this->payments()->where('status','verified')->sum('amount'); }
}
