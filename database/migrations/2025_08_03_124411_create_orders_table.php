<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_num')->nullable();
            
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('coupon_id')->nullable()->constrained('coupons')->onDelete('set null');
            
            $table->decimal('price_before_discount', 15, 2)->nullable();
            $table->enum('discount_type', ['value', 'rate'])->nullable();
            $table->decimal('discount', 15, 2)->nullable();
            $table->decimal('total_price', 15, 2)->nullable();
            $table->decimal('platform_money', 15, 2)->nullable(); // خطأ إملائي شائع، الصحيح platform
            $table->decimal('provider_money', 15, 2)->nullable();
            
            $table->enum('payment_stats', ['paid', 'not_paid'])->default('not_paid');
            $table->enum('status', ['pending', 'packed', 'shipped', 'delivered', 'paused', 'canceled'])->default('pending');
			$table->text('client_notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
