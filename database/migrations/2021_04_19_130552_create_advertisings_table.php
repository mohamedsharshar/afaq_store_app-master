<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdvertisingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('advertisings', function (Blueprint $table) {
            $table->id();
            $table->string('type',45)->nullable();
            $table->integer('ord')->default(0);
            $table->string('img',300)->nullable();
            $table->string('img_thumbnail',150)->nullable();
            $table->text('url_l')->nullable();
            $table->integer('with_id')->default(0);
            $table->text('google_adv')->nullable();
            $table->boolean('v_in_home')->default(true);
            $table->boolean('v_in_slide')->default(true);
            $table->boolean('v_in_app')->default(true);
            $table->boolean('is_active')->default(true);

            $table->softDeletes('deleted_at', 0);
            $table->timestamps();
            
            $table->string('user_ip',15)->nullable();
            $table->string('user_pc_info',230)->nullable();
            $table->integer('user_added')->default(0);
        });
        Schema::create('advertising_translation', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->text('details')->nullable();

            $table->foreignId('advertising_id')->constrained()->onDelete('cascade');
            $table->string('locale')->index();
            $table->unique(['advertising_id', 'locale']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('advertising_translation');
        Schema::dropIfExists('advertisings');
    }
}
