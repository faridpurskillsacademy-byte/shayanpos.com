<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Lead extends Model {
 protected $fillable=['name','shop_name','phone','email','product','billing_model','address','message','status','client_id'];
 public function client(){return $this->belongsTo(Client::class);}
}
