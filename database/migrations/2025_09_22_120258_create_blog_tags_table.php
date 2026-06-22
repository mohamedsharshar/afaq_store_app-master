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
        Schema::create('blog_tags', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_added')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('blog_tag_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('blog_tag_id')->nullable();
            $table->string('locale')->index();
            $table->string('name');
            $table->string('slug');

            $table->unique(['blog_tag_id', 'locale']);
            $table->unique(['locale', 'slug']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_tags');
        Schema::dropIfExists('blog_tag_translations');
    }
};
