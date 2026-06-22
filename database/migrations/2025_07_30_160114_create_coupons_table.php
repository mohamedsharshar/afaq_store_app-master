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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->integer('max_users')->default(0);
            $table->integer('users_used')->default(0);
            $table->float('discount')->nullable();
            $table->enum('discount_type', ['percentage', 'fixed'])->default('percentage');
            $table->string('code')->nullable();
            $table->boolean('is_active')->default(1);
            
            // User tracking
            $table->string('user_ip')->nullable();
            $table->string('user_pc_info')->nullable();
            $table->string('user_added')->nullable()->constrained('users')->onDelete('null');
            
            // Timestamps
            $table->timestamps();
            $table->softDeletes();
            //make expiray_date column
            $table->date('expiry_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
