<?php
namespace App\Support;
use App\Models\SiteSetting;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSettings {
    private static ?array $cache = null;

    public const DEFAULT_OG_IMAGE = 'https://shayanpos.com/images/og-image.jpg';

    public static function defaults(): array {
        return [
            // SEO
            'seo_title' => 'ShayanPOS — দোকানের POS সফটওয়্যার | বিলিং, স্টক ও অনলাইন ওয়েবসাইট',
            'seo_description' => 'ShayanPOS — বাংলাদেশের দোকানের জন্য POS বিলিং, স্টক, বাকি, আউটলেট ও অনলাইন ওয়েবসাইট সফটওয়্যার। নিজের ডোমেইন ও হোস্টিংয়ে ইনস্টল।',
            'seo_keywords' => 'POS software Bangladesh, দোকানের সফটওয়্যার, POS billing, stock management, ShayanPOS',
            'canonical_base' => 'https://shayanpos.com',
            'og_title' => 'ShayanPOS — দোকানের হিসাব, স্টক আর বিল, সব এক সফটওয়্যারে',
            'og_description' => 'অফলাইন দোকানের জন্য শুধু POS, অনলাইন দোকানের জন্য POS + ওয়েবসাইট।',
            'og_image' => self::DEFAULT_OG_IMAGE,
            // Uploaded OG image lives in the DB as a data URI (git deploy
            // wipes public/uploads on Hostinger, same fix as avatars).
            // og:image cannot be a data URI, so it is served via /og-image.
            'og_image_data' => '',
            'og_image_mime' => '',
            'og_image_width' => '',
            'og_image_height' => '',
            'og_image_updated_at' => '',
            'robots_index' => '1',
            'google_verification' => '',
            'bing_verification' => '',
            // Tracking
            'ga4_id' => '',
            'gtm_id' => '',
            'meta_pixel_id' => '4354135601390517',
            'tiktok_pixel_id' => '',
            'clarity_id' => '',
            'custom_head_script' => '',
            'custom_body_script' => '',
        ];
    }

    public static function all(): array {
        if (self::$cache !== null) return self::$cache;
        // File cache avoids 2 DB queries + schema check on every page.
        try {
            $cached = Cache::store('file')->get('shayanpos_site_settings');
            if (is_array($cached) && $cached !== []) { $merged = array_merge(self::defaults(), $cached); if (empty($merged['meta_pixel_id'])) $merged['meta_pixel_id'] = self::defaults()['meta_pixel_id']; return self::$cache = $merged; }
        } catch (\Throwable $e) {}
        $values = self::defaults();
        try {
            self::ensureTable();
            // Never load the (large) image data URI into every page render;
            // only its presence matters here. /og-image fetches it separately.
            foreach (SiteSetting::where('key', '!=', 'og_image_data')->pluck('value', 'key') as $key => $value) {
                if (array_key_exists($key, $values) && $value !== null) $values[$key] = $value;
            }
            $values['og_image_data'] = SiteSetting::where('key', 'og_image_data')
                ->whereNotNull('value')->where('value', '!=', '')->exists() ? '1' : '';
        } catch (\Throwable $e) {
            // Public site must never break because of settings storage.
        }
        if (empty($values['meta_pixel_id'])) $values['meta_pixel_id'] = self::defaults()['meta_pixel_id'];
        // Old default was the wide logo strip; social previews need the 1200x630 OG image.
        if (str_ends_with($values['og_image'] ?? '', '/images/logo.png')) {
            $values['og_image'] = self::DEFAULT_OG_IMAGE;
        }
        try { Cache::store('file')->put('shayanpos_site_settings', $values, 3600); } catch (\Throwable $e) {}
        return self::$cache = $values;
    }

    public static function get(string $key): string {
        return (string) (self::all()[$key] ?? '');
    }

    /** True when a custom OG image has been uploaded (stored in DB). */
    public static function hasCustomOgImage(?array $settings = null): bool {
        $settings ??= self::all();
        return ($settings['og_image_data'] ?? '') !== '';
    }

    /**
     * Absolute URL for og:image / twitter:image. An uploaded image wins
     * over the URL field and is served from /og-image with a version
     * query so Facebook/WhatsApp re-fetch it after a change.
     */
    public static function ogImageUrl(?array $settings = null): string {
        $settings ??= self::all();
        if (self::hasCustomOgImage($settings)) {
            $base = rtrim($settings['canonical_base'] ?: url('/'), '/');
            $v = preg_replace('/[^0-9]/', '', (string) ($settings['og_image_updated_at'] ?? ''));
            return $base.'/og-image'.($v !== '' ? '?v='.$v : '');
        }
        return (string) ($settings['og_image'] ?? '');
    }

    /** Raw stored data URI for the uploaded OG image, or null. */
    public static function ogImageDataUri(): ?string {
        try {
            self::ensureTable();
            $value = SiteSetting::where('key', 'og_image_data')->value('value');
            return ($value !== null && $value !== '') ? (string) $value : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function save(array $data): void {
        self::ensureTable();
        foreach (self::defaults() as $key => $default) {
            if (!array_key_exists($key, $data)) continue;
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $data[$key] ?? '']);
        }
        self::$cache = null;
        try { Cache::store('file')->forget('shayanpos_site_settings'); } catch (\Throwable $e) {}
    }

    private static function ensureTable(): void {
        if (!Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->longText('value')->nullable();
            });
        }
    }
}
