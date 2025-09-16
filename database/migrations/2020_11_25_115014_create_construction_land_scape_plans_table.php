<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConstructionLandScapePlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('construction_land_scape_plans', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('project_land_id');
            $table->enum('type',['construction_plan','land_scape_plan']);
            $table->string('builtup_area')->default(0);
            $table->date('start_date');
            $table->string('cost_per_unit')->default(0);
            $table->decimal('annual_progression_rate',10,2)->default(0);
            $table->decimal('contingency_rate',10,2)->default(0);
            //Payment Plan
            $table->decimal('down_payment',10,2)->default(0);
            $table->decimal('balance_rate_one',10,2)->default(0);
            $table->integer('balance_one_due_in')->default(0);
            $table->decimal('balance_rate_two',10,2)->default(0);
            $table->integer('balance_two_due_in')->default(0);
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
        Schema::dropIfExists('construction_land_scape_plans');
    }
}
