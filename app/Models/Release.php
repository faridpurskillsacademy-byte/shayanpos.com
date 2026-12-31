<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Central update distribution: one row per published software release.
 * product: pos | pos_website | both. notes = changelog (Bangla, line by line).
 * The update zip itself is hosted at download_url — files under
 * public/uploads are wiped by every git deploy on Hostinger, so only
 * the zip file name/size info is kept here.
 */
class Release extends Model {
    protected $fillable = ['version','product','notes','download_url','file_name','file_size','mandatory','released_at'];
    protected $casts = ['released_at' => 'datetime', 'mandatory' => 'boolean', 'file_size' => 'integer'];

    public const PRODUCTS = [
        'both' => 'দুটোই (POS + ওয়েবসাইট)',
        'pos' => 'শুধু POS',
        'pos_website' => 'POS + ওয়েবসাইট',
    ];

    /** Live server-e migrate na choleo release/update system jeno kaj kore. */
    public static function ensureSchema(): void {
        try {
            if (!Schema::hasTable('releases')) {
                Schema::create('releases', function (Blueprint $t) {
                    $t->id(); $t->string('version'); $t->string('product')->default('both')->index();
                    $t->text('notes')->nullable(); $t->string('download_url', 1000)->nullable();
                    $t->string('file_name')->nullable(); $t->unsignedBigInteger('file_size')->nullable();
                    $t->boolean('mandatory')->default(false);
                    $t->timestamp('released_at')->nullable(); $t->timestamps();
                });
                return;
            }
            if (!Schema::hasColumn('releases', 'product'))
                Schema::table('releases', fn (Blueprint $t) => $t->string('product')->default('both')->index());
            if (!Schema::hasColumn('releases', 'download_url'))
                Schema::table('releases', fn (Blueprint $t) => $t->string('download_url', 1000)->nullable());
            if (!Schema::hasColumn('releases', 'file_name'))
                Schema::table('releases', fn (Blueprint $t) => $t->string('file_name')->nullable());
            if (!Schema::hasColumn('releases', 'file_size'))
                Schema::table('releases', fn (Blueprint $t) => $t->unsignedBigInteger('file_size')->nullable());
            if (!Schema::hasColumn('releases', 'mandatory'))
                Schema::table('releases', fn (Blueprint $t) => $t->boolean('mandatory')->default(false));
            // Old schema had version globally unique; same version must be
            // publishable per product, so drop that index if it still exists.
            if (Schema::hasIndex('releases', 'releases_version_unique')) {
                Schema::table('releases', fn (Blueprint $t) => $t->dropUnique(['version']));
            }
        } catch (\Throwable $e) { /* migration file-o ache */ }
    }

    public function productLabel(): string {
        return self::PRODUCTS[$this->product] ?? (string) $this->product;
    }

    /** Releases that apply to a client product (pos / pos_website). */
    public static function forProduct(string $product) {
        self::ensureSchema();
        return self::whereIn('product', [$product, 'both'])->get()
            ->sort(fn ($a, $b) => version_compare($b->version, $a->version))->values();
    }

    /** Highest-version release for a product, or null when none published. */
    public static function latestFor(string $product): ?self {
        return self::forProduct($product)->first();
    }

    /** True when any release newer than $current is marked mandatory. */
    public static function mandatoryPending(string $product, ?string $current): bool {
        if (!$current) return false;
        return self::forProduct($product)->contains(
            fn ($r) => $r->mandatory && version_compare($r->version, $current, '>')
        );
    }
}
