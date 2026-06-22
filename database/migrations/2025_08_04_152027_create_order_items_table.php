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
      Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id')->nullable();
            $table->integer('parent_id')->nullable();
            $table->integer('product_id')->nullable();
            $table->decimal('price',15,2)->nullable();
            $table->integer('amount')->nullable();
            $table->decimal('total_price',15,2)->nullable();
            $table->enum('status',['pending','start','finished','not_finished'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
