<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFundingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fundings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->integer('agency_id')->default(0);
            $table->longText('description')->nullable();
            $table->string('souce')->nullable();
            $table->integer('theme_id')->default(0);
            $table->integer('work_id')->default(0);
            $table->string('slug')->nullable();
            $table->integer('status')->default(1);
            $table->integer('total_visit')->default(0);
            $table->dateTime('closing_date')->nullable();
            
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
        Schema::dropIfExists('fundings');
    }
}
