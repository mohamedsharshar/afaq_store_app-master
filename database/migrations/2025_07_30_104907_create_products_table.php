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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('type')->nullable();
            $table->integer('ord')->default(0);
            $table->string('barcode')->nullable();
            $table->string('sku')->nullable();
            $table->string('brand')->nullable();
            $table->string('unit')->nullable();
            $table->integer('item_group')->nullable();
            $table->integer('location_id')->nullable();
            $table->integer('views')->nullable();
            $table->string('active_ingredient')->nullable();

            $table->float('tax',2)->nullable();
            $table->float('selling_price', 2)->nullable();
            $table->float('sale_price', 2)->nullable();

            $table->float('whole_sale_discount',2)->nullable();
            $table->float('whole_sale_price',2)->nullable();

            $table->float('bulk_whole_sale_discount',2)->nullable();
            $table->float('bulk_whole_sale_price',2)->nullable();


            $table->float('semi_whole_sale_percentage',2)->nullable();
            $table->float('semi_whole_sale_price',2)->nullable();

            $table->float('retail_sale_percentage',2)->nullable();
            $table->float('retail_sale_price',2)->nullable();

            $table->integer('stock_quantity')->nullable();
            $table->date('expiry_date')->nullable();
            $table->boolean('is_active')->default(1);

            $table->foreignId('category_id')->nullable();
            $table->float('price', 2)->nullable();

            $table->integer('manufacturer_id')->nullable();
            $table->boolean('show')->default(0)->nullable();
            $table->boolean('non_transferable_item')->default(0)->nullable();
            $table->boolean('non_dicountable_item')->default(0)->nullable();
            $table->boolean('medicine')->default(0)->nullable();
            $table->boolean('has_expiry_date')->default(0)->nullable();
            $table->boolean('print_barcode')->default(0)->nullable();
            $table->boolean('quota')->default(0)->nullable();
            $table->integer('available_quantity_for_customer')->nullable();
            $table->float('min_invoice_value')->nullable();
            $table->string('production')->nullable();
            // $table->foreignId('company_id')->nullable();

            // User tracking
            $table->string('user_ip')->nullable();
            $table->string('user_pc_info')->nullable();
            $table->string('user_added')->nullable()->constrained('users')->onDelete('null');
            
            // Timestamps
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('product_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('locale')->index();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unique(['product_id', 'locale']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
