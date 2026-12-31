<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('client')->index();
            $t->string('phone')->nullable();
        });
        Schema::create('clients', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('shop_name'); $t->string('owner_name'); $t->string('email')->nullable();
            $t->string('phone'); $t->string('domain')->unique();
            $t->enum('product', ['pos','pos_website']); $t->enum('billing_model', ['lifetime','monthly']);
            $t->enum('status', ['active','pending','suspended','cancelled'])->default('pending');
            $t->string('hosting_provider')->nullable(); $t->date('domain_renew_at')->nullable();
            $t->date('hosting_renew_at')->nullable(); $t->date('support_until')->nullable();
            $t->string('installed_version')->nullable(); $t->text('notes')->nullable(); $t->timestamps();
        });
        Schema::create('licenses', function (Blueprint $t) {
            $t->id(); $t->foreignId('client_id')->constrained()->cascadeOnDelete();
            $t->string('key_prefix', 12)->index(); $t->string('key_hash', 64)->unique();
            $t->string('domain')->unique(); $t->enum('product', ['pos','pos_website']);
            $t->enum('type', ['lifetime','monthly']); $t->unsignedInteger('outlet_limit')->default(1);
            $t->enum('status', ['active','suspended','expired','revoked'])->default('active');
            $t->date('starts_at')->nullable(); $t->date('expires_at')->nullable();
            $t->timestamp('last_verified_at')->nullable(); $t->string('last_ip', 45)->nullable(); $t->timestamps();
        });
        Schema::create('license_checks', function (Blueprint $t) {
            $t->id(); $t->foreignId('license_id')->nullable()->constrained()->nullOnDelete();
            $t->string('domain'); $t->string('ip', 45)->nullable(); $t->string('result'); $t->timestamps();
        });
        Schema::create('invoices', function (Blueprint $t) {
            $t->id(); $t->foreignId('client_id')->constrained()->cascadeOnDelete();
            $t->string('number')->unique(); $t->string('title');
            $t->unsignedInteger('subtotal'); $t->enum('discount_type', ['percent','fixed'])->nullable();
            $t->unsignedInteger('discount_value')->default(0); $t->unsignedInteger('discount_amount')->default(0);
            $t->string('discount_reason')->nullable(); $t->unsignedInteger('total');
            $t->date('due_date')->nullable();
            $t->enum('status', ['draft','unpaid','partial','paid','cancelled'])->default('unpaid'); $t->timestamps();
        });
        Schema::create('payments', function (Blueprint $t) {
            $t->id(); $t->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $t->enum('method', ['bkash','rocket','nagad','bank','cash']);
            $t->unsignedInteger('amount'); $t->string('trxid')->nullable();
            $t->enum('status', ['pending','verified','rejected'])->default('pending');
            $t->timestamp('paid_at')->nullable(); $t->timestamps();
        });
        Schema::create('leads', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('shop_name')->nullable();
            $t->string('phone'); $t->string('email')->nullable();
            $t->enum('product', ['pos','pos_website'])->default('pos'); $t->text('message')->nullable();
            $t->enum('status', ['new','contacted','converted','lost'])->default('new'); $t->timestamps();
        });
        Schema::create('coupons', function (Blueprint $t) {
            $t->id(); $t->string('code')->unique(); $t->enum('type', ['percent','fixed']);
            $t->unsignedInteger('value'); $t->boolean('active')->default(true);
            $t->date('expires_at')->nullable(); $t->timestamps();
        });
        Schema::create('support_tickets', function (Blueprint $t) {
            $t->id(); $t->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('subject'); $t->text('message');
            $t->enum('status', ['open','answered','closed'])->default('open'); $t->timestamps();
        });
        Schema::create('releases', function (Blueprint $t) {
            $t->id(); $t->string('version')->unique(); $t->text('notes')->nullable();
            $t->timestamp('released_at')->nullable(); $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['releases','support_tickets','coupons','leads','payments','invoices','license_checks','licenses','clients'] as $t) Schema::dropIfExists($t);
        Schema::table('users', function (Blueprint $t) { $t->dropColumn(['role','phone']); });
    }
};
