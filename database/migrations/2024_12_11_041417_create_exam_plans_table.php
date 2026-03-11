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
        Schema::create('exam_plans', function (Blueprint $table) {
            $table->id();
            $table->string('class');
            $table->string('start_date');
            $table->string('end_date');
            $table->string('exam_type');
            $table->string('subject1');
            $table->string('subject1_exam_date');
            $table->string('subject1_end_time');
            $table->string('subject1_start_time');
            $table->string('subject1_syallbus');
            $table->string('subject2');
            $table->string('subject2_exam_date');
            $table->string('subject2_end_time');
            $table->string('subject2_start_time');
            $table->string('subject2_syallbus');
            $table->string('subject3');
            $table->string('subject3_exam_date');
            $table->string('subject3_end_time');
            $table->string('subject3_start_time');
            $table->string('subject3_syallbus');
            $table->string('subject4');
            $table->string('subject4_exam_date');
            $table->string('subject4_end_time');
            $table->string('subject4_start_time');
            $table->string('subject4_syallbus');
            $table->string('subject5');
            $table->string('subject5_exam_date');
            $table->string('subject5_end_time');
            $table->string('subject5_start_time');
            $table->string('subject5_syallbus');
            $table->string('subject6');
            $table->string('subject6_exam_date');
            $table->string('subject6_end_time');
            $table->string('subject6_start_time');
            $table->string('subject6_syallbus');
            $table->string('subject7');
            $table->string('subject7_exam_date');
            $table->string('subject7_end_time');
            $table->string('subject7_start_time');
            $table->string('subject7_syallbus');
            $table->string('subject8');
            $table->string('subject8_exam_date');
            $table->string('subject8_end_time');
            $table->string('subject8_start_time');
            $table->string('subject8_syallbus');
            $table->string('subject9');
            $table->string('subject9_exam_date');
            $table->string('subject9_end_time');
            $table->string('subject9_start_time');
            $table->string('subject9_syallbus');
            $table->string('subject10');
            $table->string('subject10_exam_date');
            $table->string('subject10_end_time');
            $table->string('subject10_start_time');
            $table->string('subject10_syallbus');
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
        Schema::dropIfExists('exam_plans');
    }
};
