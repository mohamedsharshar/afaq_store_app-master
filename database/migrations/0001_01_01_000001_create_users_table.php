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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email',155)->unique();
            $table->string('type')->nullable();
            $table->integer('parent_id')->nullable();
            $table->integer('role_id')->nullable();
            $table->string('gender')->nullable();
            $table->json('about')->nullable();
            $table->json('headline')->nullable();
            $table->json('feedback')->nullable();

            $table->string('password');
            $table->string('intro_video')->nullable();
            $table->rememberToken()->nullable();
            $table->string('phone', 25)->nullable();
            $table->timestamp('phone_verified_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->enum('status', array('pending','needs_review', 'active', 'suspended', 'banned',))->default('pending');
            $table->boolean('is_trusted')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('img', 100)->nullable();
            $table->string('onesignal_id')->nullable();
            $table->string('rating')->nullable();
            $table->enum('user_lang',['ar','en'])->default('ar');

            $table->timestamps();
            $table->softDeletes();

        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
