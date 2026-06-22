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
        Schema::create('setting_ms', function (Blueprint $table) {
            $table->id();
            $table->integer('type')->default(0);
            $table->string('name')->nullable();
            $table->integer('country_id')->default(0);
            $table->string('hotline_phone', 20)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->string('mobile2', 20)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('email', 250)->nullable();
            $table->text('google_map')->nullable();
            $table->string('latitude', 45)->nullable();
            $table->string('longitude', 45)->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('setting_ms_translations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 125)->nullable();
            $table->string('address', 500)->nullable();
            $table->foreignId('setting_ms_id')->constrained('setting_ms')->onDelete('cascade');
            $table->string('locale')->index();
            $table->unique(['setting_ms_id', 'locale']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setting_ms');
        Schema::dropIfExists('setting_ms_translations');
    }
};
