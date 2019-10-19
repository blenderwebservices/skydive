<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBudgetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->string('oscode')->nullable();  // Codigo segmento de onesignal
            $table->integer('type')->nullable(); // type of client : 1 - Cliente Directo, 2 - Cliente Interno
            $table->integer('staff')->nullable(); // type of client : 1 - Cliente Directo, 2 - Cliente Interno
            $table->integer('agency')->nullable(); // type of client : 1 - Cliente Directo, 2 - Cliente Interno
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
        Schema::dropIfExists('budgets');
    }
}
