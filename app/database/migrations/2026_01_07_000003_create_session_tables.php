<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. CourseSession
        Schema::create('CourseSession', function (Blueprint $table) {
            $table->integer('course_session_id')->autoIncrement();
            $table->dateTime('session_start_datetime')->nullable();
            $table->dateTime('session_end_datetime')->nullable();
            $table->dateTime('registration_start_datetime')->nullable();
            $table->dateTime('registration_end_datetime')->nullable();
            $table->string('session_status', 45)->nullable();
            $table->text('online_link')->nullable();
            $table->tinyInteger('attendance_check')->nullable();
            $table->integer('check_num')->nullable();
            $table->string('lecturer_name', 255)->nullable();
            $table->smallInteger('cancellation_deadline_days')->default(1);
            $table->integer('seats_total')->nullable();
            $table->tinyInteger('auto_close_if_full')->nullable();
            $table->tinyInteger('auto_approve_registration')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('deleted_at')->nullable();
            $table->integer('course_id');
            $table->string('uuid', 30)->nullable();

            $table->foreign('course_id')->references('course_id')->on('Course');
        });

        // 2. SessionCheckPoint (จุดเช็คชื่อ)
        Schema::create('SessionCheckPoint', function (Blueprint $table) {
            $table->integer('check_point_id')->autoIncrement();
            $table->smallInteger('sequence_number');
            $table->string('qr_secret_key', 255);
            $table->smallInteger('qr_duration_minutes')->nullable();
            $table->integer('course_session_id');
            $table->dateTime('qr_start_datetime')->nullable();
            $table->dateTime('qr_end_datetime')->nullable();

            $table->foreign('course_session_id')->references('course_session_id')->on('CourseSession');
        });

        // 3. CourseSessionLocation (สถานที่จัดอบรม - Pivot)
        Schema::create('CourseSessionLocation', function (Blueprint $table) {
            $table->integer('location_id');
            $table->integer('course_session_id');
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime')->nullable();

            // Composite Primary Key
            $table->primary(['location_id', 'course_session_id', 'start_datetime']);
            
            $table->foreign('location_id')->references('location_id')->on('Location');
            $table->foreign('course_session_id')->references('course_session_id')->on('CourseSession');
        });
    }

    public function down()
    {
        Schema::dropIfExists('CourseSessionLocation');
        Schema::dropIfExists('SessionCheckPoint');
        Schema::dropIfExists('CourseSession');
    }
};