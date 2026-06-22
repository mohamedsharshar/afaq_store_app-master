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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->integer('ord')->default(0);
            $table->integer('type')->default(0);
            $table->string('name');
            $table->string('logo')->nullable();
            $table->string('featured_image')->nullable();
            $table->longText('description')->nullable();

            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('mobile', 25)->nullable();
            $table->string('password');
            $table->rememberToken();

            $table->integer('parent_id')->default(0);
            $table->tinyInteger('is_active')->default(1);
            $table->tinyInteger('is_connected')->default(0);
            $table->integer('num_views')->default(0);
            $table->integer('top_10')->default(0);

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
        Schema::dropIfExists('companies');
    }
};
