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
        Schema::create('countries_cities', function (Blueprint $table) {
            $table->id();
            $table->string('type',15)->nullable();
            $table->unsignedBigInteger('parent_id')->default(0)->references('id')->on('countries_cities')->onDelete('cascade');
            $table->integer('ord')->default(0);
            $table->text('img')->nullable();
            $table->string('img_thumbnail',150)->nullable();
            $table->string('flag',150)->nullable();
            $table->text('country_code')->nullable();
            $table->text('dail_code')->nullable();
            $table->integer('num_views')->default(0);
            $table->boolean('is_active')->default(true);

            $table->softDeletes('deleted_at');
            $table->timestamps();
            
            $table->string('user_ip',15)->nullable();
            $table->string('user_pc_info',230)->nullable();
            $table->foreignId('user_added')->nullable()->constrained('users')->onDelete('set null');
        });
        Schema::create('countries_cities_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_city_id')->constrained('countries_cities')->onDelete('cascade');
            $table->string('name')->nullable();
            $table->string('currency_code')->nullable();
            $table->string('locale')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries_cities');
        Schema::dropIfExists('countries_cities_translations');
    }
};
