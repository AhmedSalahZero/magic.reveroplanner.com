<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectSaleableAreasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_saleable_areas', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('project_land_id');
            $table->enum('type',['residential','commercial','administrative','medical']);
            $table->string('selling_price')->default(0);
            $table->decimal('annual_progression_rate',10,2)->default(0);
            //Collection Plan
            $table->decimal('down_payment',10,2)->default(0);
            $table->decimal('annual_collection_rate',10,2)->default(0);
            $table->integer('annual_collection_count')->default(0);
            $table->decimal('installment_collection_rate',10,2)->default(0);
            $table->integer('installment_collection_count')->default(0);
            $table->enum('installment_collection_interval',['monthly','quarterly','semi-annually','annually'])->default('monthly');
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
        Schema::dropIfExists('project_saleable_areas');
    }
}
