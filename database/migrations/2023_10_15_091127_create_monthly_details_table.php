<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('monthly_details', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('monthly_report_id')->unsigned();
            $table->char('report_no');
            $table->string('issuance_month');
            //budget planing 
            $table->integer('budget_plane_pmp');
            $table->integer('budget_at_complection');
            $table->integer('personel');
            $table->integer('third_party');
            $table->integer('non_personel');
            $table->integer('operating_expenditure');
            $table->integer('inderct_cost');
            $table->integer('management_opex');
            $table->integer('investment_software');
            //---end---
            $table->integer('gross_profit'); //persen 
            $table->integer('margin_pmp');
            //progress
            $table->integer('planned_progress');
            $table->integer('Cumulative_planned_progress');
            $table->integer('actual_progress');
            $table->integer('cumulative_actual_progress');
            //---end---
            //earning
            $table->integer('planned_earning');
            $table->integer('Cumulative_planned_earning');
            $table->integer('actual_earning');
            $table->integer('cumulative_actual_earning');
            //---end---
            //cost
            $table->integer('planned_cost');
            $table->integer('Cumulative_planned_cost');
            $table->integer('actual_cost');
            $table->integer('cumulative_actual_cost');
            //---end---
            //income
            $table->integer('planned_income');
            $table->integer('Cumulative_planned_income');
            $table->integer('actual_income');
            $table->integer('cumulative_actual_income');
            //---end---
            //value
            $table->integer('planned_value');
            $table->integer('Cumulative_planned_value');
            $table->integer('actual_value');
            $table->integer('cumulative_actual_value');
            //---end---
            //man-hrs
            $table->integer('man_hrs_total_plan');
            $table->integer('planned_man_hrs');
            $table->integer('actual_man_hrs');
            $table->integer('cumulative_actual_man_hrs');
            $table->integer('earned_man_hrs');
            $table->integer('cumulative_earned_man_hrs');
            //---end---
            $table->integer('cpi');
            $table->integer('spi');
            $table->integer('eac');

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
        Schema::dropIfExists('monthly_details');
    }
};
