<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\{License, LicenseCheck, Release};
use Illuminate\Http\Request;

/**
 * Central update check for client installs.
 *
 * GET /api/updates/check?product=pos&version=1.0.0&domain=shop.com&license_key=SHP-...
 *
 * product: pos | shop | pos_website (shop = POS + website).
 * With a valid license: full answer incl. download_url.
 * Without a license key: latest version info only, update_available
 * stays false and download_url is hidden (license_required: true).
 * With an invalid license key: 403, update_available false.
 */
class UpdateController extends Controller {
    public function check(Request $request) {
        $data = $request->validate([
            'product' => 'required|string|in:pos,shop,pos_website,website',
            'version' => 'nullable|string|max:20',
            'domain' => 'nullable|string|max:150',
            'license_key' => 'nullable|string|max:64',
            'key' => 'nullable|string|max:64',
        ]);
        $product = in_array($data['product'], ['shop', 'pos_website', 'website'], true) ? 'pos_website' : 'pos';
        $current = $data['version'] ?? null;
        $latest = Release::latestFor($product);

        $base = [
            'product' => $product,
            'current_version' => $current,
            'latest_version' => $latest?->version,
            'update_available' => false,
            'mandatory' => false,
            'changelog' => null,
            'download_url' => null,
            'file_name' => null,
            'file_size' => null,
            'released_at' => $latest?->released_at?->toDateString(),
        ];

        $key = $data['license_key'] ?? $data['key'] ?? null;
        if (!$key) {
            return response()->json($base + [
                'license_required' => true,
                'message' => 'আপডেট পেতে লাইসেন্স কী পাঠান (license_key)।',
            ]);
        }

        [$valid, $result, $license] = $this->verifyLicense($key, $data['domain'] ?? null);
        LicenseCheck::create([
            'license_id' => $license?->id,
            'domain' => $this->normalizeDomain($data['domain'] ?? ($license?->domain ?? '')),
            'ip' => $request->ip(),
            'result' => 'update_check_'.$result,
        ]);
        if (!$valid) {
            return response()->json($base + [
                'license_required' => true,
                'result' => $result,
                'message' => 'লাইসেন্স যাচাই হয়নি, তাই আপডেট দেওয়া যাচ্ছে না।',
            ], 403);
        }

        $license->forceFill(['last_verified_at' => now(), 'last_ip' => $request->ip()])->save();
        if ($current) $license->client()->update(['installed_version' => $current]);

        $available = $latest && $current
            ? version_compare($latest->version, $current, '>')
            : (bool) $latest;

        return response()->json(array_merge($base, [
            'update_available' => $available,
            'mandatory' => $available && Release::mandatoryPending($product, $current ?: '0.0.0'),
            'changelog' => $latest?->notes,
            'download_url' => $available ? $latest?->download_url : null,
            'file_name' => $available ? $latest?->file_name : null,
            'file_size' => $available ? $latest?->file_size : null,
            'result' => $result,
        ]));
    }

    /** Same rules as POST /api/license/verify. Returns [valid, result, license]. */
    private function verifyLicense(string $key, ?string $domain): array {
        $license = License::where('key_hash', License::hashKey($key))->first();
        if (!$license) return [false, 'invalid_key', null];
        if ($domain && $license->domain !== $this->normalizeDomain($domain)) {
            return [false, 'domain_mismatch', $license];
        }
        if ($license->status !== 'active') return [false, $license->status, $license];
        if ($license->expires_at && $license->expires_at->isPast()) {
            $grace = $license->expires_at->copy()
                ->addDays(config('shayanpos.billing.grace_days'))->isFuture();
            return [$grace, $grace ? 'grace' : 'expired', $license];
        }
        return [true, 'valid', $license];
    }

    private function normalizeDomain(string $domain): string {
        return strtolower(preg_replace('#^https?://|/.*$#', '', trim($domain)));
    }
}
