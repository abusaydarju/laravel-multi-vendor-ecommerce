<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('customer')->index();
            $t->string('phone')->nullable();
        });
        Schema::create('vendors', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('shop_name'); $t->string('slug')->unique();
            $t->string('phone'); $t->string('address')->nullable();
            $t->string('status')->default('pending')->index();
            $t->decimal('commission_rate',5,2)->default(5);
            $t->timestamps();
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->foreignId('vendor_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name'); $t->string('slug')->unique(); $t->text('description')->nullable();
            $t->unsignedInteger('price'); $t->unsignedInteger('stock')->default(0);
            $t->string('status')->default('pending')->index(); $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('customer_name'); $t->string('customer_phone'); $t->string('customer_address');
            $t->string('delivery_zone'); $t->unsignedInteger('delivery_charge');
            $t->unsignedInteger('subtotal'); $t->unsignedInteger('total');
            $t->string('payment_method')->default('cod'); $t->string('status')->default('pending')->index();
            $t->timestamps();
        });
        Schema::create('sub_orders', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('vendor_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('subtotal'); $t->decimal('commission_rate',5,2);
            $t->unsignedInteger('commission_amount'); $t->unsignedInteger('vendor_earning');
            $t->string('status')->default('pending'); $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('sub_order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained(); $t->foreignId('vendor_id')->constrained();
            $t->string('product_name'); $t->unsignedInteger('unit_price');
            $t->unsignedInteger('quantity'); $t->unsignedInteger('line_total'); $t->timestamps();
        });
        Schema::create('payout_requests', function (Blueprint $t) {
            $t->id(); $t->foreignId('vendor_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('amount'); $t->string('method'); $t->string('account_number');
            $t->string('status')->default('pending')->index(); $t->string('admin_note')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['payout_requests','order_items','sub_orders','orders','products','categories','vendors'] as $t) Schema::dropIfExists($t);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role','phone']));
    }
};
