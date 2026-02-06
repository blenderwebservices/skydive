<?php
namespace migrations;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ScsModelsV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dropzone', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->engine = 'InnoDB';
        });

        Schema::create('schedule', function (Blueprint $table) {
            $table->increments('id');
            $table->string('description')->nullable();
            $table->time('hour');
            $table->string('day_week');
            $table->integer('capacity');
            $table->boolean('is_enabled');
            $table->timestamps();
            $table->softDeletes();

            $table->engine = 'InnoDB';
        });

        Schema::create('dropzone_schedule', function (Blueprint $table) {
            $table->integer('dropzone_id')->unsigned();
            $table->integer('schedule_id')->unsigned();
            $table->integer('is_enabled')->nullable()->unsigned();
            $table->integer('exception_from')->nullable()->unsigned();
            $table->integer('exception_to')->nullable()->unsigned();

            $table->nullableTimestamps();
            $table->engine = 'InnoDB';
            $table->primary(['dropzone_id', 'schedule_id']);
        });

        Schema::create('exception', function (Blueprint $table) {
            $table->increments('id');
            $table->string('description')->nullable();
            $table->time('hour');
            $table->date('date');
            $table->integer('capacity');
            $table->boolean('is_enabled');
            $table->softDeletes();

            $table->timestamps();
            $table->engine = 'InnoDB';
        });

        Schema::create('dropzone_exception', function (Blueprint $table) {
            $table->integer('dropzone_id')->unsigned();
            $table->integer('exception_id')->unsigned();
            $table->softDeletes();

            $table->nullableTimestamps();
            $table->engine = 'InnoDB';
            $table->primary(['dropzone_id', 'exception_id']);
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('dropzone');
        Schema::drop('schedule');
        Schema::drop('schedule_dropzone');
        Schema::drop('exception');
        Schema::drop('exception_dropzone');
    }
}
