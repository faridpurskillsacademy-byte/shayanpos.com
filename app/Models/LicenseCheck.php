<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LicenseCheck extends Model {
 protected $fillable=['license_id','domain','ip','result'];
}
