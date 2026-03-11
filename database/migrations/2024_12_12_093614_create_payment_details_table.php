<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_details', function (Blueprint $table) {
            $table->id();
            $table->string('student_id');
            $table->string('class');
            $table->string('total_fees');
            $table->string('payment_date');
            $table->string('concession_fees');
            $table->string('remaing_fees');
            $table->string('payment_period');
            $table->string('paid_fees_amount');
            $table->string('payment_method');
            $table->string('balance_fees_amount');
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
        Schema::dropIfExists('payment_details');
    }
};
