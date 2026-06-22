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
        Schema::create('weekly_discount_items', function (Blueprint $table) {
            $table->id();
            $table->integer('weekly_discount_id')->nullable();
            $table->integer('type')->default(1)->nullable();
            $table->integer('item_id')->nullable();
            $table->decimal('discount')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weekly_discount_items');
    }
};
