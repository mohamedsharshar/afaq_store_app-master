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
        Schema::create('company_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();

            $table->string('facility_name')->nullable();
            $table->string('tel', 25)->nullable();
            $table->string('website', 1000)->nullable();

            $table->string('tax_number', 45)->nullable();
            $table->string('commercial_number', 45)->nullable();
            $table->string('tax_num_file')->nullable();
            $table->string('commercial_num_file')->nullable();

            $table->unsignedBigInteger('country_id')->default(0);
            $table->unsignedBigInteger('city_id')->default(0);
            $table->string('region')->nullable();
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 8)->default(0);
            $table->decimal('longitude', 11, 8)->default(0);

            $table->integer('min_order_amount')->default(0);
            $table->decimal('delivery_cost', 8, 2)->default(0);
            $table->integer('min_delivery_time')->default(30);
            $table->integer('max_delivery_time')->default(60);
            $table->integer('preparation_time')->default(15);

            $table->boolean('women_service')->default(true);
            $table->boolean('table_booking')->default(false);
            $table->json('payment_methods')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_details');
    }
};
