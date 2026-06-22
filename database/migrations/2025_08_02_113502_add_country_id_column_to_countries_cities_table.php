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
        Schema::table('countries_cities', function (Blueprint $table) {
            $table->foreignId('country_id')->nullable()->constrained('countries_cities')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('countries_cities', function (Blueprint $table) {
            $table->dropColumn('country_id');
        });
    }
};
