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
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('preparer_id')->nullable();
            $table->timestamp('preparation_started_at')->nullable();
            $table->timestamp('preparation_completed_at')->nullable();
            $table->decimal('new_total_price', 15, 2)->nullable();


            $table->enum('status', ['pending', 'preparing', 'waiting_customer_approval', 'packed', 'shipped', 'delivered', 'paused', 'canceled'])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['preparer_id', 'preparation_started_at', 'preparation_completed_at', 'new_total_price']);
            $table->enum('status', ['pending', 'packed', 'shipped', 'delivered', 'paused', 'canceled'])->default('pending')->change();

        });
    }
};
