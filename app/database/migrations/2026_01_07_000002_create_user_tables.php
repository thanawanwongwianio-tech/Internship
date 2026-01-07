<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. User (Login Info)
        Schema::create('User', function (Blueprint $table) {
            $table->string('username', 45)->primary();
            $table->string('email', 255)->unique();
            $table->string('password', 255);
            $table->string('status', 255)->nullable()->comment('internal/external');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('deleted_at')->nullable();
            
            $table->integer('role_id');
            $table->foreign('role_id')->references('role_id')->on('Role');
        });

        // 2. UserInformation (Profile Info)
        Schema::create('UserInformation', function (Blueprint $table) {
            $table->integer('user_information_id')->autoIncrement();
            $table->integer('title_id')->nullable();
            $table->string('firstname', 255);
            $table->string('lastname', 255);
            $table->string('phone_number', 45)->nullable();
            $table->string('institute', 255)->nullable();
            $table->string('contact_address', 255)->nullable();
            $table->dateTime('created_at')->nullable();
            $table->dateTime('deleted_at')->nullable();
            $table->string('username', 45)->unique();
            $table->integer('faculty_id')->nullable();
            $table->integer('department_id')->nullable();

            $table->foreign('username')->references('username')->on('User')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('title_id')->references('title_id')->on('Title')->onDelete('set null')->onUpdate('cascade');
            $table->foreign('faculty_id')->references('faculty_id')->on('Faculty');
            $table->foreign('department_id')->references('department_id')->on('Department');
        });
    }

    public function down()
    {
        Schema::dropIfExists('UserInformation');
        Schema::dropIfExists('User');
    }
};