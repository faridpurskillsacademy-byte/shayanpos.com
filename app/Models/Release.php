<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Release extends Model {
 protected $fillable=['version','notes','released_at']; protected $casts=['released_at'=>'datetime'];
}
