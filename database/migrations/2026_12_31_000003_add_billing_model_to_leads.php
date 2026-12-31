<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('leads') && !Schema::hasColumn('leads', 'billing_model')) {
            Schema::table('leads', fn (Blueprint $t) => $t->string('billing_model')->default('lifetime'));
        }
    }
    public function down(): void {
        if (Schema::hasColumn('leads', 'billing_model')) {
            Schema::table('leads', fn (Blueprint $t) => $t->dropColumn('billing_model'));
        }
    }
};
