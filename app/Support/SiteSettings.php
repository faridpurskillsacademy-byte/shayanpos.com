<?php
namespace App\Support;
use App\Models\SiteSetting;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SiteSettings {
    private static ?array $cache = null;

    public static function defaults(): array {
        return [
            // SEO
            'seo_title' => 'ShayanPOS — দোকানের POS সফটওয়্যার | বিলিং, স্টক ও অনলাইন ওয়েবসাইট',
            'seo_description' => 'ShayanPOS — বাংলাদেশের দোকানের জন্য POS বিলিং, স্টক, বাকি, আউটলেট ও অনলাইন ওয়েবসাইট সফটওয়্যার। নিজের ডোমেইন ও হোস্টিংয়ে ইনস্টল।',
            'seo_keywords' => 'POS software Bangladesh, দোকানের সফটওয়্যার, POS billing, stock management, ShayanPOS',
            'canonical_base' => 'https://shayanpos.com',
            'og_title' => 'ShayanPOS — দোকানের হিসাব, স্টক আর বিল, সব এক সফটওয়্যারে',
            'og_description' => 'অফলাইন দোকানের জন্য শুধু POS, অনলাইন দোকানের জন্য POS + ওয়েবসাইট।',
            'og_image' => 'https://shayanpos.com/images/og-image.jpg',
            'robots_index' => '1',
            'google_verification' => '',
            'bing_verification' => '',
            // Tracking
            'ga4_id' => '',
            'gtm_id' => '',
            'meta_pixel_id' => '',
            'tiktok_pixel_id' => '',
            'clarity_id' => '',
            'custom_head_script' => '',
            'custom_body_script' => '',
        ];
    }

    public static function all(): array {
        if (self::$cache !== null) return self::$cache;
        $values = self::defaults();
        try {
            self::ensureTable();
            foreach (SiteSetting::pluck('value', 'key') as $key => $value) {
                if (array_key_exists($key, $values) && $value !== null) $values[$key] = $value;
            }
        } catch (\Throwable $e) {
            // Public site must never break because of settings storage.
        }
        // Old default was the wide logo strip; social previews need the 1200x630 OG image.
        if (str_ends_with($values['og_image'] ?? '', '/images/logo.png')) {
            $values['og_image'] = 'https://shayanpos.com/images/og-image.jpg';
        }
        return self::$cache = $values;
    }

    public static function get(string $key): string {
        return (string) (self::all()[$key] ?? '');
    }

    public static function save(array $data): void {
        self::ensureTable();
        foreach (self::defaults() as $key => $default) {
            if (!array_key_exists($key, $data)) continue;
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $data[$key] ?? '']);
        }
        self::$cache = null;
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
