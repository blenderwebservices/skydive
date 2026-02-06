<?php
namespace migrations;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOffersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offer', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code')->nullable();
            $table->string('description')->nullable();
            $table->string('type')->nullable();
            $table->integer('price');
            
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('dropzone_offer', function (Blueprint $table) {
            $table->integer('dropzone_id')->unsigned();
            $table->integer('offer_id')->unsigned();

            $table->boolean('is_enabled');
            $table->integer('has_price')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->primary(['dropzone_id', 'offer_id']);
            $table->engine = 'InnoDB';
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('offers');
        Schema::drop('booking_offer');
    }
}
