<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class License extends Model {
 protected $fillable=['client_id','key_prefix','key_hash','domain','product','type','outlet_limit','status','starts_at','expires_at','last_verified_at','last_ip'];
 protected $hidden=['key_hash'];
 protected $casts=['starts_at'=>'date','expires_at'=>'date','last_verified_at'=>'datetime'];
 public function client(){return $this->belongsTo(Client::class);}
 public static function generateKey(): string { $p=fn()=>strtoupper(substr(bin2hex(random_bytes(3)),0,4)); return 'SHP-'.$p().'-'.$p().'-'.$p(); }
 public static function hashKey(string $k): string { return hash('sha256', strtoupper(trim($k))); }
}
