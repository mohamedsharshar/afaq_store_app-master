<?php

use Composer\Semver\Constraint\Constraint;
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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->integer('ord')->default(0);
        
            $table->string('img')->nullable();
            $table->string('img_thumbnail')->nullable();
            $table->date('ends_at')->nullable();
            $table->float('price', 2)->default(0);

            // User tracking
            $table->string('user_ip')->nullable();
            $table->string('user_pc_info')->nullable();
            $table->string('user_added')->nullable()->constrained('users')->onDelete('null');
            $table->boolean('is_active')->default(1);
            
            // Timestamps
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('sale_translation', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('details')->nullable();
            $table->timestamps();

            $table->foreignId('sale_id')->constrained()->onDelete('cascade');
            $table->string('locale')->index();
            $table->unique(['sale_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_translation');
        Schema::dropIfExists('sales');
    }
};
