<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('support_ticket_attachments')) Schema::create('support_ticket_attachments', function (Blueprint $t) {
            $t->id(); $t->foreignId('support_ticket_id')->constrained()->cascadeOnDelete();
            $t->foreignId('support_ticket_reply_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('original_name'); $t->string('stored_path');
            $t->string('mime_type')->nullable(); $t->unsignedBigInteger('size')->default(0); $t->timestamps();
        });
        Schema::table('support_ticket_replies', function (Blueprint $t) {
            if (!Schema::hasColumn('support_ticket_replies', 'rating')) $t->unsignedTinyInteger('rating')->nullable();
            if (!Schema::hasColumn('support_ticket_replies', 'rated_at')) $t->timestamp('rated_at')->nullable();
        });
    }
    public function down(): void {
        Schema::dropIfExists('support_ticket_attachments');
        Schema::table('support_ticket_replies', fn (Blueprint $t) => $t->dropColumn(['rating','rated_at']));
    }
};
