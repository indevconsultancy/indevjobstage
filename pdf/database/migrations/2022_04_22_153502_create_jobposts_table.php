<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobpostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jobposts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('logo')->nullable();
            $table->integer('organisation_id')->default(0);
            $table->string('job_type')->nullable();
            $table->integer('country_id')->default(0);
            $table->integer('state_id')->default(0);
            $table->longText('description')->nullable();
            $table->string('email_for_cv')->nullable();
            $table->string('url_for_cv')->nullable();
            $table->integer('experiance_id')->default(0);
            $table->integer('jobposition_id')->default(0);
            $table->string('slug')->nullable();
            $table->date('closing_date')->nullable();
            $table->integer('status')->default(1);
            $table->integer('total_visit')->default(0);
            $table->integer('is_paid')->default(0);
            $table->integer('rank')->default(0);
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
        Schema::dropIfExists('jobposts');
    }
}
