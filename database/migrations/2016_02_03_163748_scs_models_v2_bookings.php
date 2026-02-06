<?php
namespace migrations;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ScsModelsV2Bookings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('dropzone_id')->nullable()->unsigned();
            $table->integer('seller_id')->nullable()->unsigned();
            
            $table->integer('promo_id')->nullable()->unsigned();

            $table->string('code');
            $table->date('jump_date');
            $table->time('jump_time');
            $table->string('budget');
            $table->date('follow_date');
            
            $table->string('comments');
            $table->string('comments_usr');
            
            $table->integer('is_pending');
            $table->datetime('is_pending_date');
            $table->boolean('flag_change_date');

            $table->string('org_name');
            $table->string('org_phone');
            $table->string('org_email');

            $table->integer('is_confirmed');

            $table->timestamps();
            $table->softDeletes();

            $table->engine = 'InnoDB';
        });

        Schema::create('customer', function (Blueprint $table) {
            $table->increments('id');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('identification');
            $table->string('email');
            $table->string('phone');
            $table->string('phone_work')->nullable();
            $table->string('phone_mobile')->nullable();
            $table->integer('user_id')->unsigned()->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->engine = 'InnoDB';
        });

        Schema::create('booking_customer', function (Blueprint $table) {
            $table->integer('booking_id')->unsigned();
            $table->integer('customer_id')->unsigned();

            $table->integer('jump_id')->unsigned()->nullable();
            $table->integer('multimedia_id')->unsigned()->nullable();

            $table->boolean('is_leader');
            $table->boolean('has_confirmed');
            $table->boolean('has_jumped');
            $table->integer('has_deposit')->nullabe();
            $table->string('clave_promo')->nullabe();
            $table->string('clave_budget')->nullabe();
            $table->integer('has_price')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->primary(['booking_id', 'customer_id']);
            $table->engine = 'InnoDB';
        });


        Schema::create('payment', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('booking_id')->unsigned()->nullable();
            $table->integer('customer_id')->unsigned()->nullable();

            $table->integer('user_id')->unsigned()->nullable();

            $table->string('openpay_trans_id')->nullable();
            $table->string('payment_plan')->nullable();

            $table->string('type')->nullable();
            $table->string('concept')->nullable();
            $table->string('transaction_string')->nullable();
            $table->string('currency')->nullable();
            $table->string('additional_data')->nullable();

            $table->double('amount')->nullable();
            $table->double('receipt_amount')->nullable();
            
            $table->boolean('is_verified')->nullable();
            $table->boolean('is_conciliated')->nullable();
            $table->integer('is_conciliated_by')->unsigned()->nullable();
            $table->timestamps();
            $table->softDeletes();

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
        Schema::drop('booking');
        Schema::drop('customer');
        Schema::drop('booking_customer');
        Schema::drop('payment');
    }
}
