<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('invoice_items')) Schema::create('invoice_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $t->string('code')->nullable(); $t->string('description');
            $t->unsignedInteger('quantity')->default(1); $t->unsignedInteger('unit_price')->default(0);
            $t->unsignedInteger('amount')->default(0); $t->timestamps();
        });
        if (!Schema::hasColumn('leads','client_id')) Schema::table('leads', fn (Blueprint $t) => $t->foreignId('client_id')->nullable()->constrained()->nullOnDelete());
        if (!Schema::hasColumn('invoices','advance_amount')) Schema::table('invoices', function (Blueprint $t) {
            $t->unsignedInteger('advance_amount')->default(0); $t->text('notes')->nullable();
        });
    }
    public function down(): void {
        Schema::dropIfExists('invoice_items');
        if (Schema::hasColumn('leads','client_id')) Schema::table('leads', fn (Blueprint $t) => $t->dropConstrainedForeignId('client_id'));
        if (Schema::hasColumn('invoices','advance_amount')) Schema::table('invoices', fn (Blueprint $t) => $t->dropColumn(['advance_amount','notes']));
    }
};
