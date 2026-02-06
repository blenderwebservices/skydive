<?php
namespace migrations;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReferrals extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('referral', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code');
            $table->string('referredBy_code')->nullable();
            $table->string('referredBy_id')->nullable();
            $table->boolean('taken_flag')->nullable();
            $table->integer('taken_booking_id')->nullable();
            $table->string('taken_booking_code')->nullable();
            $table->dateTime('date')->nullable();
            $table->boolean('is_confirmed')->nullable();
            $table->integer('amount')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('promotions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code');
            $table->integer('dropzone_id')->unsigned();
            $table->integer('min_pax');
            $table->integer('max_pax');
            $table->integer('promo_amount');
            $table->boolean('is_active');
            $table->date('is_active_from');
            $table->date('is_active_to');

            $table->string('template_booking');
            $table->string('template_mail');
            $table->string('template_invite');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('referrals');
        Schema::drop('promotions');
    }
}
