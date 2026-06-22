<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Blog;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        if (!Schema::hasColumn('blogs', 'slug')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->string('slug')->nullable()->after('id');
            });
        }

        if (Schema::hasColumn('blog_translations', 'slug')) {
            Schema::table('blog_translations', function (Blueprint $table) {
                // Drop the index first, handling potential differences in driver
                try {
                    $table->dropUnique('blog_translations_locale_slug_unique');
                } catch (\Exception $e) {
                    // Ignore if index doesn't exist or already dropped
                }
            });

            Schema::table('blog_translations', function (Blueprint $table) {
                $table->dropColumn('slug');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blog_translations', function (Blueprint $table) {
            if (!Schema::hasColumn('blog_translations', 'slug')) {
                $table->string('slug')->nullable();
            }
        });

        Schema::table('blogs', function (Blueprint $table) {
            if (Schema::hasColumn('blogs', 'slug')) {
                $table->dropColumn('slug');
            }
        });
    }
};
