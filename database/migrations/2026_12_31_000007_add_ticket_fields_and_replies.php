<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('support_tickets', function (Blueprint $t) {
            $t->string('priority')->default('normal')->index();
            $t->string('category')->nullable();
            $t->timestamp('last_reply_at')->nullable();
            $t->timestamp('closed_at')->nullable();
        });
        Schema::create('support_ticket_replies', function (Blueprint $t) {
            $t->id(); $t->foreignId('support_ticket_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->text('message'); $t->boolean('is_admin')->default(false); $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('support_ticket_replies');
        Schema::table('support_tickets', fn (Blueprint $t) => $t->dropColumn(['priority','category','last_reply_at','closed_at']));
    }
};
