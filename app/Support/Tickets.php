<?php
namespace App\Support;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Schema, Storage};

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

    /** WHMCS-style attachment: allowed extension + size (per file 20MB, ekbare sorbochcho 5 file). */
    public const ATTACH_EXTS = ['jpg','jpeg','png','gif','txt','pdf','zip','csv','doc','docx','xls','xlsx','xlsm','log','mp3','wav'];
    public const ATTACH_MAX_KB = 20480;
    public static function attachmentRules(): array {
        return ['attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|max:'.self::ATTACH_MAX_KB.'|mimes:'.implode(',', self::ATTACH_EXTS)];
    }
    public static function attachmentNote(): string {
        return 'অনুমোদিত ফাইল: .'.implode(', .', self::ATTACH_EXTS).' (প্রতি ফাইল সর্বোচ্চ ২০ MB, একবারে সর্বোচ্চ ৫টি)';
    }
    /** Upload kora file private storage-e rakhe; download shudhu login kore ticket-er malik/admin. */
    public static function storeAttachments(Request $request, $ticket, $reply = null): int {
        $n = 0;
        foreach ((array) $request->file('attachments', []) as $file) {
            if (!$file || !$file->isValid()) continue;
            $path = $file->store('ticket-attachments/'.$ticket->id, 'local');
            $ticket->attachments()->create([
                'support_ticket_reply_id' => $reply?->id, 'user_id' => auth()->id(),
                'original_name' => $file->getClientOriginalName(), 'stored_path' => $path,
                'mime_type' => $file->getClientMimeType(), 'size' => $file->getSize()]);
            $n++;
        }
        return $n;
    }
    public static function deleteAttachmentFiles($ticket): void {
        foreach ($ticket->attachments as $a) Storage::disk('local')->delete($a->stored_path);
    }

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
            if (Schema::hasTable('support_ticket_replies')) {
                if (!Schema::hasColumn('support_ticket_replies', 'rating'))
                    Schema::table('support_ticket_replies', fn (Blueprint $t) => $t->unsignedTinyInteger('rating')->nullable());
                if (!Schema::hasColumn('support_ticket_replies', 'rated_at'))
                    Schema::table('support_ticket_replies', fn (Blueprint $t) => $t->timestamp('rated_at')->nullable());
            }
            if (!Schema::hasTable('support_ticket_attachments')) Schema::create('support_ticket_attachments', function (Blueprint $t) {
                $t->id(); $t->foreignId('support_ticket_id')->constrained()->cascadeOnDelete();
                $t->foreignId('support_ticket_reply_id')->nullable()->constrained()->cascadeOnDelete();
                $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $t->string('original_name'); $t->string('stored_path');
                $t->string('mime_type')->nullable(); $t->unsignedBigInteger('size')->default(0); $t->timestamps();
            });
            if (!Schema::hasTable('support_ticket_replies')) Schema::create('support_ticket_replies', function (Blueprint $t) {
                $t->id(); $t->foreignId('support_ticket_id')->constrained()->cascadeOnDelete();
                $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $t->text('message'); $t->boolean('is_admin')->default(false); $t->timestamps();
            });
        } catch (\Throwable $e) { /* migration file-o ache */ }
    }
}
