<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('personalinfo', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('father_name')->nullable();
            $table->date('dob')->nullable();
            $table->string("gender")->nullable();
            $table->string('nationality')->nullable();
            $table->integer('age')->nullable();
            $table->string('contact')->nullable();
            $table->string('mobile')->nullable();
            $table->string('email')->unique();
            $table->string('current_address')->nullable();
            $table->string('permanent_address')->nullable();
            $table->string('cnic')->nullable();
            $table->string('program')->nullable();
            $table->string('category')->nullable();
            $table->string('timing')->nullable();
            $table->string('clg')->nullable();
            $table->string('board')->nullable();
            $table->integer('roll')->nullable();
            $table->date('passing_year')->nullable();
            $table->integer('total_marks')->nullable();
            $table->integer('obtained_marks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personalinfo');
    }
};
