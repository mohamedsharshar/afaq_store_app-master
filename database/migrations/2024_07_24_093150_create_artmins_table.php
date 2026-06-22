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
        Schema::create('art_mins', function (Blueprint $table) {
            $table->id();
            $table->string('type')->nullable(); 
            $table->integer('category_id')->nullable()->references('id')->on('categories')->onDelete('cascade');; 
            $table->integer('ord')->default(0); 
            $table->string('name', 125)->nullable(); 
            $table->text('img')->nullable(); 
            $table->string('img_thumbnail', 150)->nullable();
            $table->text('details')->nullable();
            $table->boolean('is_active')->default(true); 
            $table->date('date')->nullable();
            $table->softDeletes();
            $table->timestamps(); 

            $table->string('user_ip')->nullable();
            $table->string('user_pc_info')->nullable();
            $table->foreignId('user_added')->nullable()->constrained('users')->onDelete('set null');
        });
        Schema::create('art_min_translations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 125)->nullable(); 
            $table->text('details')->nullable();
            $table->timestamps(); 

            $table->foreignId('art_min_id')->constrained('art_mins')->onDelete('cascade');
            $table->string('locale')->index();
            $table->unique(['art_min_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('art_mins');
        Schema::dropIfExists('art_min_translations');
    }
};
