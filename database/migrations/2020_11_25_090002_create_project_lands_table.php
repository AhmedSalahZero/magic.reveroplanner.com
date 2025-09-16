<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectLandsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_lands', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('user_id')->nullable();
            $table->date('start_date')->nullable();
            $table->integer('duration')->nullable();
            $table->date('selling_start_date')->nullable();
            $table->integer('government_id')->nullable();
            $table->integer('cities_id')->nullable();
            $table->decimal('return_rate',10,2)->nullable();
            $table->string('land_area')->nullable();
            $table->string('land_cost')->nullable();
            $table->string('design_drawing_cost')->nullable();
            $table->string('offical_permissions')->nullable();
            $table->decimal('down_payment',10,2)->nullable();
            $table->decimal('balance_rate',10,2)->nullable();
            $table->decimal('interest_rate',10,2)->nullable();
            $table->integer('installment_count')->nullable();
            $table->enum('balance_rate_interval',['monthly','quarterly','semi-annually','annually'])->nullable();
            //Mix & Use
            $table->string('residentail')->nullable();
            $table->string('commercial')->nullable();
            $table->string('administrative')->nullable();
            $table->string('medical')->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('project_lands');
    }
}
