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
        Schema::create('company_supported_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('country_id');
            $table->unsignedBigInteger('city_id');
            $table->string('region')->nullable();
            $table->decimal('delivery_cost', 8, 2)->nullable();
            $table->integer('delivery_time')->nullable();
            $table->decimal('min_order_amount', 8, 2)->nullable();
            $table->tinyInteger('is_active')->default(1);

            $table->string('user_ip', 45)->nullable();
            $table->text('user_device_info')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_supported_areas');
    }
};
