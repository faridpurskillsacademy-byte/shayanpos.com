<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Client extends Model {
 protected $fillable=['user_id','shop_name','owner_name','email','phone','domain','product','billing_model','status','hosting_provider','domain_renew_at','hosting_renew_at','support_until','installed_version','notes'];
 protected $casts=['domain_renew_at'=>'date','hosting_renew_at'=>'date','support_until'=>'date'];
 public function user(){return $this->belongsTo(User::class);} public function licenses(){return $this->hasMany(License::class);} public function invoices(){return $this->hasMany(Invoice::class);}
}
