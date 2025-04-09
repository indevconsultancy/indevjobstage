<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecruiterSeletedsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('recruiter_seleteds', function (Blueprint $table) {
            $table->id();
            $table->integer('jobsecker_id')->nullable();
            $table->integer('recruiter_id')->nullable();
            $table->integer('skill_id')->nullable();
            $table->string('custom_skill')->nullable();
            $table->string('description')->nullable();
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
        Schema::dropIfExists('recruiter_seleteds');
    }
}
