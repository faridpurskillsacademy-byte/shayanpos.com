<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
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
        Schema::table('releases', function (Blueprint $t) {
            if (!Schema::hasColumn('releases', 'product')) $t->string('product')->default('both')->index();
            if (!Schema::hasColumn('releases', 'download_url')) $t->string('download_url', 1000)->nullable();
            if (!Schema::hasColumn('releases', 'file_name')) $t->string('file_name')->nullable();
            if (!Schema::hasColumn('releases', 'file_size')) $t->unsignedBigInteger('file_size')->nullable();
            if (!Schema::hasColumn('releases', 'mandatory')) $t->boolean('mandatory')->default(false);
        });
        // Same version must be publishable per product.
        if (Schema::hasIndex('releases', 'releases_version_unique')) {
            Schema::table('releases', fn (Blueprint $t) => $t->dropUnique(['version']));
        }
    }

    public function down(): void {
        Schema::table('releases', function (Blueprint $t) {
            $t->dropColumn(['product', 'download_url', 'file_name', 'file_size', 'mandatory']);
        });
    }
};
