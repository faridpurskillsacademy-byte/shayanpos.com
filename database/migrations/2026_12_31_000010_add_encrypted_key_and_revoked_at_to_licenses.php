<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasColumn('licenses', 'key_encrypted')) {
            Schema::table('licenses', fn (Blueprint $t) => $t->text('key_encrypted')->nullable());
        }
        if (!Schema::hasColumn('licenses', 'revoked_at')) {
            Schema::table('licenses', fn (Blueprint $t) => $t->timestamp('revoked_at')->nullable());
        }
    }
    public function down(): void {
        Schema::table('licenses', function (Blueprint $t) {
            $cols = [];
            if (Schema::hasColumn('licenses', 'key_encrypted')) $cols[] = 'key_encrypted';
            if (Schema::hasColumn('licenses', 'revoked_at')) $cols[] = 'revoked_at';
            if ($cols) $t->dropColumn($cols);
        });
    }
};
