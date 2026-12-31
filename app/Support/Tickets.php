<?php
namespace App\Support;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Support ticket system: status/priority/category labels + live schema guard. */
class Tickets {
    public static function statuses(): array {
        return ['open' => 'খোলা (উত্তর বাকি)', 'answered' => 'উত্তর দেওয়া হয়েছে', 'closed' => 'বন্ধ'];
    }
    public static function priorities(): array {
        return ['low' => 'কম', 'normal' => 'সাধারণ', 'high' => 'বেশি', 'urgent' => 'জরুরি'];
    }
    public static function categories(): array {
        return ['general' => 'সাধারণ জিজ্ঞাসা', 'billing' => 'বিল / পেমেন্ট', 'license' => 'লাইসেন্স',
            'technical' => 'কারিগরি সমস্যা', 'website' => 'ওয়েবসাইট', 'training' => 'ট্রেনিং / শেখা'];
    }
    public static function statusLabel(?string $s): string { return self::statuses()[$s] ?? ($s ?: '—'); }
    public static function priorityLabel(?string $p): string { return self::priorities()[$p] ?? 'সাধারণ'; }
    public static function categoryLabel(?string $c): string { return self::categories()[$c] ?? 'সাধারণ জিজ্ঞাসা'; }

    /** Live server-e migrate na choleo ticket system jeno kaj kore. */
    public static function ensureSchema(): void {
        try {
            if (Schema::hasTable('support_tickets')) {
                if (!Schema::hasColumn('support_tickets', 'priority'))
                    Schema::table('support_tickets', fn (Blueprint $t) => $t->string('priority')->default('normal')->index());
                if (!Schema::hasColumn('support_tickets', 'category'))
                    Schema::table('support_tickets', fn (Blueprint $t) => $t->string('category')->nullable());
                if (!Schema::hasColumn('support_tickets', 'last_reply_at'))
                    Schema::table('support_tickets', fn (Blueprint $t) => $t->timestamp('last_reply_at')->nullable());
                if (!Schema::hasColumn('support_tickets', 'closed_at'))
                    Schema::table('support_tickets', fn (Blueprint $t) => $t->timestamp('closed_at')->nullable());
            }
            if (!Schema::hasTable('support_ticket_replies')) Schema::create('support_ticket_replies', function (Blueprint $t) {
                $t->id(); $t->foreignId('support_ticket_id')->constrained()->cascadeOnDelete();
                $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $t->text('message'); $t->boolean('is_admin')->default(false); $t->timestamps();
            });
        } catch (\Throwable $e) { /* migration file-o ache */ }
    }
}
