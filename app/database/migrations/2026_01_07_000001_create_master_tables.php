<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Role
        Schema::create('Role', function (Blueprint $table) {
            $table->integer('role_id')->autoIncrement();
            $table->string('role_name', 45)->unique();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('deleted_at')->nullable();
        });

        // 2. Title
        Schema::create('Title', function (Blueprint $table) {
            $table->integer('title_id')->autoIncrement();
            $table->string('title_name', 50)->comment('เช่น นาย, นาง, นางสาว');
        });

        // 3. Faculty
        Schema::create('Faculty', function (Blueprint $table) {
            $table->integer('faculty_id')->autoIncrement();
            $table->string('faculty_name', 255)->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('deleted_at')->nullable();
        });

        // 4. Department
        Schema::create('Department', function (Blueprint $table) {
            $table->integer('department_id')->autoIncrement();
            $table->string('department_name', 255)->nullable();
            $table->datetime('created_at')->nullable();
            $table->dateTime('deleted_at')->nullable();
        });

        // 5. Location
        Schema::create('Location', function (Blueprint $table) {
            $table->integer('location_id')->autoIncrement();
            $table->enum('location_type', ['online', 'onsite'])->nullable();
            $table->string('room_name', 255)->nullable();
            $table->integer('floor')->nullable();
            $table->tinyInteger('is_active')->default(1);
            $table->dateTime('created_at')->nullable();
            $table->dateTime('deleted_at')->nullable();
        });

        // 6. Course (หลักสูตร)
        Schema::create('Course', function (Blueprint $table) {
            $table->integer('course_id')->autoIncrement();
            $table->string('course_name_th', 255)->nullable();
            $table->string('course_name_en', 255)->nullable();
            $table->text('description')->nullable();
            $table->tinyInteger('status')->nullable()->comment('1 = เปิด / 0 = ปิด');
            $table->dateTime('created_at')->nullable();
            $table->dateTime('deleted_at')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('Course');
        Schema::dropIfExists('Location');
        Schema::dropIfExists('Department');
        Schema::dropIfExists('Faculty');
        Schema::dropIfExists('Title');
        Schema::dropIfExists('Role');
    }
};