<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSocialsTable extends Migration {

	public function up()
	{
		Schema::create('social_media', function(Blueprint $table) {
			$table->id();
			$table->integer('ord')->default(0);
			$table->integer('ord_footer')->default(0);
			$table->string('name', 125)->nullable();
			$table->string('image', 255)->nullable();
			$table->string('image_type')->nullable();
			$table->string('url_link')->nullable();
			$table->string('is_active')->nullable();
			
            $table->string('user_ip',17)->nullable();
            $table->string('user_pc_info',230)->nullable();
            $table->foreignId('user_added')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
			$table->softDeletes();
		});
	}

	public function down()
	{
		Schema::drop('social_media');
	}
}
