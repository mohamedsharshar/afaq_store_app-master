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
        Schema::create('static_pages', function (Blueprint $table) {
            $table->id(); 
            $table->integer('ord')->default(0); 
            $table->text('img')->nullable();
            $table->string('img_thumbnail',150)->nullable();
            $table->boolean('is_active')->default(true); 

            $table->timestamps(); 
            $table->softDeletes();
            $table->string('user_ip',15)->nullable();
            $table->string('user_pc_info',230)->nullable();
            $table->foreignId('user_added')->nullable()->constrained('users')->onDelete('set null'); // Assuming 'users' is the name of the users table
        });

        Schema::create('static_page_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('static_page_id')->constrained('static_pages')->onDelete('cascade');
            $table->string('locale')->index();
            $table->string('name', 255)->nullable();
            $table->text('details')->nullable();
            $table->unique(['static_page_id', 'locale']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('static_pages');
    }
};
