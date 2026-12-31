<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\{License, LicenseCheck};
use Illuminate\Http\Request;
class LicenseController extends Controller {
    public function verify(Request $request) {
        $data = $request->validate(['key'=>'required|string|max:64','domain'=>'required|string|max:150',
            'version'=>'nullable|string|max:20']);
        $domain = strtolower(preg_replace('#^https?://|/.*$#','',trim($data['domain'])));
        $license = License::where('key_hash', License::hashKey($data['key']))->first();
        $result = 'invalid_key'; $valid = false; $grace = false;
        if ($license && $license->domain !== $domain) { $result = 'domain_mismatch'; }
        elseif ($license && $license->status !== 'active') { $result = $license->status; }
        elseif ($license && $license->expires_at && $license->expires_at->isPast()) {
            $grace = $license->expires_at->copy()->addDays(config('shayanpos.billing.grace_days'))->isFuture();
            $result = $grace ? 'grace' : 'expired'; $valid = $grace;
        } elseif ($license) { $result = 'valid'; $valid = true; }
        LicenseCheck::create(['license_id'=>$license?->id,'domain'=>$domain,'ip'=>$request->ip(),'result'=>$result]);
        if ($license && $valid) {
            $license->forceFill(['last_verified_at'=>now(),'last_ip'=>$request->ip()])->save();
            if (!empty($data['version'])) $license->client()->update(['installed_version'=>$data['version']]);
        }
        return response()->json([
            'valid'=>$valid,'result'=>$result,'grace'=>$grace,
            'product'=>$license?->product,'type'=>$license?->type,
            'outlet_limit'=>$license?->outlet_limit,
            'expires_at'=>$license?->expires_at?->toDateString(),
            'offline_grace_days'=>config('shayanpos.billing.offline_grace_days'),
        ], $valid ? 200 : 403);
    }
}
