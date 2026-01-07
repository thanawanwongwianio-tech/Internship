<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Enrollment
        Schema::create('Enrollment', function (Blueprint $table) {
            $table->integer('enrollment_id')->autoIncrement();
            $table->dateTime('registration_date')->nullable();
            $table->tinyInteger('registration_status');
            $table->string('completion_status', 45)->nullable();
            $table->string('evaluation_status', 45)->nullable();
            $table->decimal('final_score', 5, 2)->nullable();
            $table->integer('course_session_id');
            $table->string('username', 45);

            $table->foreign('course_session_id')->references('course_session_id')->on('CourseSession');
            $table->foreign('username')->references('username')->on('User');
        });

        // 2. CourseAttendance
        Schema::create('CourseAttendance', function (Blueprint $table) {
            $table->integer('enrollment_id');
            $table->integer('check_point_id');
            $table->timestamp('timestamp');
            $table->string('check_status', 45)->nullable();

            $table->primary(['enrollment_id', 'check_point_id']);

            $table->foreign('enrollment_id')->references('enrollment_id')->on('Enrollment');
            $table->foreign('check_point_id')->references('check_point_id')->on('SessionCheckPoint');
        });
    }

    public function down()
    {
        Schema::dropIfExists('CourseAttendance');
        Schema::dropIfExists('Enrollment');
    }
};