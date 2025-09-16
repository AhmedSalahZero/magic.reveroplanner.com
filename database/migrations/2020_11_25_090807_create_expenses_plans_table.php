<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExpensesPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('expenses_plans', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('project_id');
            $table->string('marketing_campain')->default(0);
            $table->string('monthly_marketing_expensese')->default(0);
            $table->decimal('sales_commission_rate',10,2)->default(0);
            $table->enum('sales_commission_payment_interval',['monthly','quarterly','semi-annually','annually'])->default('monthly');
            $table->string('monthly_general_expenses')->default(0);
            $table->decimal('expenses_annual_progression',10,2)->default(0);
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
        Schema::dropIfExists('expenses_plans');
    }
}
