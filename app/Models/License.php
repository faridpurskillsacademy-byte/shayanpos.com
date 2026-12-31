<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{Crypt, Schema};

class License extends Model {
 protected $fillable=['client_id','key_prefix','key_hash','key_encrypted','domain','product','type','outlet_limit','status','starts_at','expires_at','last_verified_at','last_ip','revoked_at'];
 protected $hidden=['key_hash','key_encrypted'];
 protected $casts=['starts_at'=>'date','expires_at'=>'date','last_verified_at'=>'datetime','revoked_at'=>'datetime'];
 public function client(){return $this->belongsTo(Client::class);}
 public static function generateKey(): string { $p=fn()=>strtoupper(substr(bin2hex(random_bytes(3)),0,4)); return 'SHP-'.$p().'-'.$p().'-'.$p(); }
 public static function hashKey(string $k): string { return hash('sha256', strtoupper(trim($k))); }

 /** Live server-e migrate na choleo view/regenerate/revoke jeno kaj kore. */
 public static function ensureSchema(): void {
   try {
     if (!Schema::hasColumn('licenses','key_encrypted'))
       Schema::table('licenses', fn (Blueprint $t) => $t->text('key_encrypted')->nullable());
     if (!Schema::hasColumn('licenses','revoked_at'))
       Schema::table('licenses', fn (Blueprint $t) => $t->timestamp('revoked_at')->nullable());
   } catch (\Throwable $e) { /* migration file-o ache */ }
 }

 /**
  * Notun license issue: key hash diye verify hoy, ar encrypted copy thake
  * jate admin/client poreo license page theke key view/copy korte pare.
  * Returns [License, plainKey].
  */
 public static function issue(array $attrs): array {
   self::ensureSchema();
   $key = self::generateKey();
   $license = self::create($attrs + [
     'key_prefix' => substr($key,0,8),
     'key_hash' => self::hashKey($key),
     'key_encrypted' => Crypt::encryptString($key),
     'status' => $attrs['status'] ?? 'active',
   ]);
   return [$license, $key];
 }

 /** Plain key (view/copy-r jonno). Purono hash-only license-e null — regenerate lagbe. */
 public function plainKey(): ?string {
   if (empty($this->key_encrypted)) return null;
   try { return Crypt::decryptString($this->key_encrypted); }
   catch (\Throwable $e) { return null; }
 }

 /** Notun key: purono key sathe sathe invalid. Revoked thakle abar active hobe. */
 public function regenerate(): string {
   self::ensureSchema();
   $key = self::generateKey();
   $this->forceFill([
     'key_prefix' => substr($key,0,8),
     'key_hash' => self::hashKey($key),
     'key_encrypted' => Crypt::encryptString($key),
     'status' => 'active',
     'revoked_at' => null,
   ])->save();
   return $key;
 }

 /** Revoke: verify API ei key-te ar valid bolbe na. */
 public function revoke(): void {
   self::ensureSchema();
   $this->forceFill(['status'=>'revoked','revoked_at'=>now()])->save();
 }
}
