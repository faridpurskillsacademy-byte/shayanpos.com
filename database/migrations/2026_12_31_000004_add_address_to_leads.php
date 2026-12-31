<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (!Schema::hasColumn('leads', 'address')) {
            Schema::table('leads', fn (Blueprint $t) => $t->string('address')->nullable());
        }
    }
    public function down(): void {
        if (Schema::hasColumn('leads', 'address')) {
            Schema::table('leads', fn (Blueprint $t) => $t->dropColumn('address'));
        }
    }
};
