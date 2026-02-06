<?php
namespace migrations;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ScsModelsV2Data extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jump', function (Blueprint $table) {
            $table->increments('id');
            $table->string('description')->nullable();
            $table->string('type');
            $table->string('altitude');
            $table->string('template_mail')->nullable();
            $table->double('referral_price')->nullable();
            $table->double('office_price');
            $table->double('regular_price');
            $table->double('desired_price');
            $table->double('desired_deposit')->nullable();
            $table->boolean('online_enabled')->nullable();
            $table->double('online_deposit')->nullable();
            $table->integer('min_users')->nullable();
            $table->integer('max_users')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->engine = 'InnoDB';
        });

        Schema::create('multimedia', function (Blueprint $table) {
            $table->increments('id');
            $table->string('description')->nullable();
            $table->string('name');
            $table->double('price');
            $table->timestamps();
            $table->softDeletes();

            $table->engine = 'InnoDB';
        });

        Schema::create('dropzone_jump', function (Blueprint $table) {
            $table->integer('dropzone_id')->unsigned();
            $table->integer('jump_id')->unsigned();
            $table->double('zone_price');

            $table->nullableTimestamps();
            $table->engine = 'InnoDB';
            $table->primary(['dropzone_id', 'jump_id']);
        });

        Schema::create('dropzone_multimedia', function (Blueprint $table) {
            $table->integer('dropzone_id')->unsigned();
            $table->integer('multimedia_id')->unsigned();

            $table->nullableTimestamps();
            $table->engine = 'InnoDB';
            $table->primary(['dropzone_id', 'multimedia_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('jump');
        Schema::drop('multimedia');
        Schema::drop('dropzone_jump');
        Schema::drop('dropzone_multimedia');
    }
}
