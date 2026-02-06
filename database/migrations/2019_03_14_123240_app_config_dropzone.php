<?php
namespace migrations;

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AppConfigDropzone extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dropzone_app_config', function (Blueprint $table) {
            $table->integer('dropzone_id')->unsigned();
            $table->integer('app_config_id')->unsigned();
            $table->double('zone_price');

            $table->nullableTimestamps();
            $table->engine = 'InnoDB';
            $table->primary(['dropzone_id', 'app_config_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('dropzone_app_config');
    }
}
