<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectSaleableAreasAnnualRatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_saleable_areas_annual_rates', function (Blueprint $table) {
            $table->id();
            $table->integer('foreign_id');
            $table->enum('type',['residential','commercial','administrative','medical','construction_plan','land_scape_plan']);
            $table->integer('year');
            $table->decimal('rate',10,2)->default(0);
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
        Schema::dropIfExists('project_saleable_areas_annual_rates');
    }
}
