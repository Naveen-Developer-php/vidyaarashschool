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
        Schema::create('student_details', function (Blueprint $table) {
            $table->id();
            $table->string('register_number');
            $table->string('name');
            $table->string('surname');
            $table->string('father_name');
            $table->string('mother_name');
            $table->string('dob');
            $table->string('aadhar_no')->unique();
            $table->string('birth_place');
            $table->string('birth_city');
            $table->string('birth_state');
            $table->string('birth_district');
            $table->string('disability');
            $table->string('religion');
            $table->string('mother_tongue');
            $table->string('caste');
            $table->string('category');
            $table->string('last_school_attened');
            $table->string('standard');
            $table->string('registerd_address');
            $table->string('mobile_no')->unique();
            $table->string('lanline_no')->unique();
            $table->string('email')->unique();
            $table->string('current_city');
            $table->string('current_state');
            $table->string('current_district');
            $table->string('current_pincode');
            $table->string('blood_group');
            $table->string('idtification_mark');
            $table->string('photo');
            $table->string('bith_certi');
            $table->string('user_id');
            $table->string('login_status');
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
        Schema::dropIfExists('student_details');
    }
};
