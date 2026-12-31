<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        // Profile photos are stored as data URIs in the DB so git deploys
        // wiping public/uploads cannot delete them.
        if (!Schema::hasColumn('users', 'avatar')) {
            Schema::table('users', fn (Blueprint $t) => $t->longText('avatar')->nullable());
        } elseif (!in_array(Schema::getColumnType('users', 'avatar'), ['text', 'longtext', 'mediumtext'], true)) {
            Schema::table('users', fn (Blueprint $t) => $t->longText('avatar')->nullable()->change());
        }
    }
    public function down(): void {
        // Keep the column; narrowing it would truncate stored photos.
    }
};
