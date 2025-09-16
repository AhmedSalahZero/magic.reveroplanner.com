<?php

namespace App\Http\Controllers;

use App\ProjectLand;
use App\Redirects\SalesPlansRedirects;
use App\SalesItems\DurationYears;
use App\Traits\ProjectTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class DashboardController extends Controller
{
    use ProjectTrait;
    public function form($projectLand,DurationYears $durationYears)
    {
        $slug = null;
        if( request()->is('*/project_results/view')){
            $slug = $projectLand;
            $projectLand = $this->project($projectLand);
        }else{
            $projectLand = ProjectLand::findOrFail($projectLand);
        }
        $duration_months_in_years = $durationYears->years(@$projectLand->start_date,@$projectLand->selling_start_date,((@$projectLand->duration*12)-1),'years');
        $total_sales = $this->sales($projectLand,$duration_months_in_years);
        $total_areas = (@$projectLand->residential??0) +( @$projectLand->commercial??0 )+ (@$projectLand->administrative??0) + (@$projectLand->medical??0);
        $total_constructionAndLandScape = $this->constructionAndLandScape($projectLand,$durationYears);
        // Calculation Of Last Operating Date
        $sales_last_date = array_key_last(array_filter($total_sales['total_sales_as_dates']??[]));
        $constructionAndLandScape_totals = $this->finalTotal($total_constructionAndLandScape['total_sales_in_dates']);
        $constructionAndLandScape_last_date = array_key_last(array_filter($constructionAndLandScape_totals??[]));
        $last_operating_date = (strtotime($sales_last_date) > strtotime($constructionAndLandScape_last_date)) ? $sales_last_date :$constructionAndLandScape_last_date;

        // $last_operating_date = $last_operating_date==null ? ' 01-01-2020'

        $duration_months_in_years_total_project = $durationYears->years(@$projectLand->start_date,@$projectLand->start_date,((@$projectLand->duration*12)-1),'years');$total_constructionAndLandScape = $this->constructionAndLandScape($projectLand, $durationYears);
        $total_land_payment = $this->projectLand($projectLand,$duration_months_in_years_total_project);
        $total_land = array_sum(array_column($total_land_payment, 'interest_amount'));
        // dd($total_land_payment);
        // dd(array_combine(array_column($total_land_payment, 'date'),$total_land_payment));
        $design_and_permission_cost = @$projectLand->design_drawing_cost + @$projectLand->offical_permissions;
        $total_land += @$projectLand->land_cost;
        $marketing_expenses = [@$projectLand->selling_start_date,@$projectLand->expensesPlan->marketing_campain];
        $total_marketing = @$total_sales['marketing'] + @$projectLand->expensesPlan->marketing_campain ;

        $general_expenses_array = $this->generalExpenses($projectLand,$duration_months_in_years_total_project,$last_operating_date);

        $general_expenses =  array_sum($general_expenses_array) ;
        $plan =@$projectLand->sensitivity;
        $sales_forms = (new SalesPlansRedirects)->salesForms($projectLand);
        $construction_plan = @$projectLand->constructionLandplans()->where('type','construction_plan')->first()->cost_per_unit;
        $land_scape_plan = @$projectLand->constructionLandplans()->where('type','land_scape_plan')->first()->cost_per_unit;
        // Total Capital Calclation
            //CashIn = Sales Collection
        $cashIn = @$total_sales['total_sales_collection'];

        //CashOut
            //Land Payment
            $land_payment = array();
            array_walk($total_land_payment ,function($data) use(&$land_payment){
                $land_payment[$data['date']] = $data['interest_payment'] + $data['variable_installment'];
            });
            //Construction Payment & LandScape Payment
            $construction_landScape_payment =  $total_constructionAndLandScape['total_payment'];
            //Expenses Payment
            $marketing_expense_rate = isset($total_sales['marketing_array']) && @count($total_sales['marketing_array']) > 0 ? $total_sales['marketing_array'] : [];
            $marketing_campaine = isset($projectLand->selling_start_date) ? [date('d-m-Y',strtotime(@$projectLand->selling_start_date)) => @$projectLand->expensesPlan->marketing_campain] : [];
            $general_expenses_payment = $general_expenses_array;

            $design_permission_payment = isset($projectLand->start_date) ? [date('d-m-Y',strtotime(@$projectLand->start_date)) => (@$projectLand->design_drawing_cost+@$projectLand->offical_permissions)] : [];
            $sales_commission = isset($total_sales['commission']) && @count($total_sales['commission']) > 0 ? @$total_sales['commission'] : [];

            $dates = array_keys(array_merge($cashIn,$land_payment,$construction_landScape_payment,$marketing_expense_rate,$marketing_campaine,$general_expenses_payment,$design_permission_payment,$sales_commission));

            array_multisort(array_map('strtotime',array_values($dates)),SORT_ASC,$dates);


            $total_sales_commission = 0;
            if (isset($total_sales['commission']) && $total_sales['commission'] != 0){
                $total_sales_commission =array_sum($total_sales['commission']);
            }

            $total_project = $total_constructionAndLandScape['totals']['construction_plan'] + @$total_constructionAndLandScape['totals']['land_scape_plan'] + $design_and_permission_cost +$total_land + $general_expenses + $total_sales_commission + $total_marketing;

            $profit = $total_sales['total_sales'] - $total_project;

            $taxes = ($profit > 0) ?  ($profit * ($projectLand->taxes_rate/100)) : 0;
            $profit_after_tax = $profit - $taxes;

            $tax_payment = [$last_operating_date => $taxes];

            $monthly_net_cash_flow = array();
            $accumelated_net_cash_flow = array();
            $accumelated_net_cash_flow_value = 0;
            array_walk($dates, function($date) use ($tax_payment,&$accumelated_net_cash_flow,&$accumelated_net_cash_flow_value,$cashIn,$land_payment,$construction_landScape_payment,$marketing_expense_rate,$marketing_campaine,$general_expenses_payment,$design_permission_payment,$sales_commission,&$monthly_net_cash_flow) {
                $month_cash_flow =  ($cashIn[$date] ?? 0) - (($land_payment[$date] ?? 0)+($construction_landScape_payment[$date] ?? 0)+($marketing_expense_rate[$date] ?? 0)+($marketing_campaine[$date] ?? 0) + ($tax_payment[$date] ??0 ) + ($general_expenses_payment[$date] ?? 0)+($design_permission_payment[$date] ?? 0)+($sales_commission[$date] ?? 0));
                $accumelated_net_cash_flow_value += $month_cash_flow;
                $monthly_net_cash_flow[$date] = $month_cash_flow;
                $accumelated_net_cash_flow[$date] = $accumelated_net_cash_flow_value;
            });
            //Chart
            $accumelated_net_cash_flow_chart = array();
            array_walk($accumelated_net_cash_flow,function($value,$date) use(&$accumelated_net_cash_flow_chart){
                $accumelated_net_cash_flow_chart[]=[
                    'date' => date("Y-m-d",strtotime($date)),
                    'price' => number_format($value),
                ];
            });

            $accumelated_net_cash_flow_chart = array_slice($accumelated_net_cash_flow_chart,0,36);
            $capital = min($accumelated_net_cash_flow) <= 0 ?  (-1*min($accumelated_net_cash_flow)) : __("NA");
            $capital_date =null;

            if($capital != __("NA")){
                $capital_date =  min($accumelated_net_cash_flow) <= 0 ?  array_keys($accumelated_net_cash_flow, min($accumelated_net_cash_flow)) : null;
                $capital_date = ($capital_date !== null) ? ($capital_date[0]??null) : null;
            }
            $irr = $this->irr($monthly_net_cash_flow,$projectLand);
        return view('admin.dashboard',compact('slug','profit_after_tax','taxes','profit','total_project','total_sales_commission','capital_date','accumelated_net_cash_flow_chart','irr','capital','plan','sales_forms','construction_plan','land_scape_plan','general_expenses','total_areas','total_sales','total_constructionAndLandScape','total_land','design_and_permission_cost','projectLand','total_marketing'));
    }
    //Sales => total_sales
    public function sales($projectLand,$selling_dates)
    {
        // selling_start_date
        $sales_forms = (new SalesPlansRedirects)->salesForms($projectLand);
        //Info For Sales Calculation
        $projectSaleableArea_info = [];
        foreach($sales_forms as $sales_form_type){
            $area = $projectLand->$sales_form_type;
            $projectSaleableArea = $projectLand->plans()->where('type',$sales_form_type)->first();
            $sensitivity = @$projectLand->sensitivity->$sales_form_type ?? 0;
            //With Sensitivity
            if($projectSaleableArea != null ){
                $selling_price = $projectSaleableArea->selling_price * (1+($sensitivity/100));
                $years_percentages = $projectSaleableArea->saleableAreasAnnualRate()->where('type',$sales_form_type)->get();
                $years_percentages = Arr::pluck($years_percentages,'rate','year');
                $annual_progression = $projectSaleableArea->annual_progression_rate;
                $projectSaleableArea_info[$sales_form_type]= [
                    'area' => $area,
                    'selling_price' => $selling_price,
                    'years_percentages' => $years_percentages,
                    'annual_progression' => $annual_progression,
                    'projectSaleableArea' => $projectSaleableArea
                ];
            }
        }
        //Sales Duration Results through the Duration
        $total_sales = 0;
        $total_sales_as_dates = [];
        $marketing_expense_rate_total = 0;
        $expense_commission_rate_total = 0;
        $sales_values_amounts =[];
        $collection_per_date = [];
        $marketing_expense_rate =[];
        $collection_array = [];
        foreach($projectSaleableArea_info as $name_of_salesarea=> $sales_area_plan){
            $sales_values =  array();
            $counter = 0;
            $inflation = 0;
            $interval  = 0;
            $projectSaleableArea = $sales_area_plan['projectSaleableArea'];

            foreach($selling_dates as $year => $months){
               $month_count_per_year =  @array_count_values($months)[1];
                $salesarea_per_month = $month_count_per_year == 0 || $month_count_per_year==null ? 0 : ($sales_area_plan['selling_price']*(@$sales_area_plan['years_percentages'][$year]/100)*$sales_area_plan['area'])/$month_count_per_year ;
                $annual_progression = $sales_area_plan['annual_progression']/100;

                array_walk($months, function($value,$date) use ($projectLand,$name_of_salesarea,$projectSaleableArea,&$sales_values,&$counter,$annual_progression,&$inflation,&$interval,$salesarea_per_month,&$collection_array,&$marketing_expense_rate) {
                    if($value == 1){

                        if($counter == 0){
                            $inflation = 1;
                        }else{
                            if($counter%12 ==0){
                                $interval  = $counter/12;
                                $inflation = pow((1+$annual_progression),($interval));
                            }
                        }
                        $amount = $salesarea_per_month*$inflation;
                        $sales_values[$date] =  $amount;
                        $marketing =  ($amount* (@$projectLand->expensesPlan->monthly_marketing_expensese/100));
                        $commission = ($amount* (@$projectLand->expensesPlan->sales_commission_rate/100));
                        isset($marketing_expense_rate['marketing'][$date]) ?   $marketing_expense_rate['marketing'][$date] += $marketing : $marketing_expense_rate['marketing'][$date] = $marketing;
                        isset($marketing_expense_rate['commission'][$date]) ? $marketing_expense_rate['commission'][$date] += $commission : $marketing_expense_rate['commission'][$date] = $commission ;

                        $collection_per_date = $this->collection($projectSaleableArea,$date,$amount);
                        $collection_array[$name_of_salesarea][$date] = $collection_per_date;
                        $counter++;
                    }
                });
            }
            $total_sales_as_dates[$name_of_salesarea] = $sales_values;
            $total_amount_per_area = array_sum($sales_values);
            $sales_values_amounts[]=['name'=>__(ucfirst($name_of_salesarea)) ,'total'=>number_format($total_amount_per_area)];
            $total_sales +=  $total_amount_per_area;
        }
        $total_sales_as_dates = $this->finalTotal($total_sales_as_dates);

        if(isset($projectLand->expensesPlan->sales_commission_payment_interval) && @$projectLand->expensesPlan->sales_commission_payment_interval == 'quarterly'){

            $quarterly_result = array();
            $counter = 1;
            $total_interval = 0;
            $array_count = @count($marketing_expense_rate['commission']);
            array_walk($marketing_expense_rate['commission'] , function($value,$date) use(&$quarterly_result,&$counter,&$total_interval,$array_count){
                if($counter%3 == 0 ){
                    $total_interval += $value;
                    $quarterly_result[$date] = $total_interval;
                    $total_interval =0 ;
                }elseif($array_count == $counter){
                    $total_interval += $value;
                    $quarterly_result[$date] = $total_interval;
                    $total_interval =0 ;
                }else{
                    $total_interval += $value;
                }
                $counter++;

            });
            $marketing_expense_rate['commission'] = $quarterly_result;
        }

        $total_collection_final =[];

        if(count($collection_array) > 0){
            foreach($collection_array as $name => $collection_of_each_sales){
                foreach( $collection_of_each_sales as $date => $collection){
                    foreach($collection as $date => $amount){
                        if(isset($total_collection_final[$date])){
                            $total_collection_final[$date] += $amount;
                        }else{
                            $total_collection_final[$date] = $amount;
                        }
                    }
                }

            }
        }
        $total_areas = ($projectLand->residential??0) +( $projectLand->commercial??0 )+ ($projectLand->administrative??0) + ($projectLand->medical??0);
        array_multisort(array_map('strtotime',array_keys($total_collection_final)),SORT_ASC, $total_collection_final);
        $sales_avg = $total_areas != 0 ? $total_sales/$total_areas : 0;
        $marketing = @$marketing_expense_rate['marketing'] != null ? array_sum(@$marketing_expense_rate['marketing']) : 0;
        return ['total_sales_as_dates'=>$total_sales_as_dates,'total_sales' =>$total_sales, 'total_sales_collection'=>$total_collection_final,'sales_avg'=>$sales_avg,'chart_data'=>$sales_values_amounts,'marketing'=>$marketing,'commission'=>@$marketing_expense_rate['commission'] , 'marketing_array' =>@$marketing_expense_rate['marketing']];

    }
    public function intervalNumber($interval)
    {
        if($interval == 'monthly'){
            $count = 1;
        }elseif ($interval == 'quarterly'){
            $count = 3;
        }elseif ($interval == 'semi-annually'){
            $count = 6;
        }elseif ($interval == 'annually'){
            $count = 12;
        }else{
            $count = 1;
        }

        return $count;
    }
    public function installmentCountPerYear($interval)
    {
        if($interval == 'monthly'){
            $count = 1;
        }elseif ($interval == 'quarterly'){
            $count = 3;
        }elseif ($interval == 'semi-annually'){
            $count = 6;
        }elseif ($interval == 'annually'){
            $count = 12;
        }else{
            $count = 1;
        }

        return $count;
    }
    public function collection($projectLand,$row_date,$amount){

        $payment = [];


        $amount;
        $row_date;

        $annual_start_from = 12;

        //annual
        $end_annual_date = $annual_start_from +(($projectLand->annual_collection_count-1) *12);
        //Installment

        $skips_count = 0;
        $instalment_count = $projectLand->installment_collection_count;

        $start_installment_date = $this->intervalNumber($projectLand->installment_collection_interval);
        $end_installment_collection_month = $start_installment_date + (($instalment_count - 1) * $start_installment_date);

        $total_instalment_monthes = [];



        $collection_interval_num = $this->intervalNumber($projectLand->installment_collection_interval);
        $interval_number = $this->installmentCountPerYear($projectLand->installment_collection_interval);
        $total = $interval_number ==0 ? 0 :  (($instalment_count/ $interval_number)*12)+$collection_interval_num;

        $end_interval = 0;

        $end_interval =( $instalment_count * $collection_interval_num)+$collection_interval_num;

        for ($i = 0 ;$i < $end_interval ; $i+=$collection_interval_num) {
            $total_instalment_monthes[$i] = $instalment_count != 0 && $instalment_count != null ? ($amount * ( $projectLand->installment_collection_rate  / 100 )) /$instalment_count : 0;

        }

        $counter =0;
        for ($i=0; $i <= $total  ; $i++){
            $date = strtotime("+". $i ."month", strtotime($row_date));


            // Contract
            if ($projectLand->down_payment > 0 && $i == 0){

                if (isset($payment[$i])) {
                    $payment[$i]['contract'] = $amount  * ($projectLand->down_payment / 100);
                }else{
                    $payment[$i] = [
                        'month' => date("01-m-Y", $date) ,
                        'instalment' => 0,
                        'contract' => $amount  * ($projectLand->down_payment / 100),
                        'annual' => 0,
                    ];
                }
            }
            // Annual
            if( $projectLand->annual_collection_rate > 0 && $i == $annual_start_from && $i <= $end_annual_date ) {

                $percentage_amount = $amount  * ($projectLand->annual_collection_rate / 100);

                if (isset($payment[$i])) {
                    $payment[$i]['annual'] = $percentage_amount / $projectLand->annual_collection_count;
                }else{
                    $payment[$i] = [
                        'month' => date("01-m-Y", $date),
                        'instalment' => 0,
                        'contract' => 0,
                        'annual' => $percentage_amount / $projectLand->annual_collection_count,
                    ];
                }
                $annual_start_from += 12;
            }


            // instalment
            if ($projectLand->installment_collection_rate  > 0 && $i == $start_installment_date && $i <= $end_installment_collection_month) {


                if (isset($payment[$i])) {
                    $payment[$i]['instalment'] = $total_instalment_monthes[$i];
                }else{

                    $payment[$i] = [
                        'month' => date("01-m-Y", $date),
                        'instalment' => $total_instalment_monthes[$i],
                        'contract' => 0,
                        'annual' => 0,
                    ];
                }
                $start_installment_date += $collection_interval_num ;
            }
        }
        $final_payment= array();
         array_walk($payment, function($payment) use(&$final_payment)
        {
            $total = $payment['instalment'] + $payment['contract'] +$payment['annual'];
            $final_payment[$payment['month']] = $total;
        });

        return $final_payment ;
    }
    public function daysToMonths($days)
    {
        $coverage_months = 0;
       if ($days == 30 || $days == 15) {
            $coverage_months = 1;
        }elseif ($days == 60 || $days == 45) {
            $coverage_months = 2;
        }elseif ($days == 90 || $days == 75) {
            $coverage_months = 3;
        }elseif ($days == 120) {
            $coverage_months = 4;
        }elseif ($days == 150) {
            $coverage_months = 5;
        }elseif ($days == 180) {
            $coverage_months = 6;
        }
        return $coverage_months;
    }
    public function constructionAndLandScape($projectLand,DurationYears $durationYears)
    {
        // selling_start_date
        $construction_plan = $projectLand->constructionLandplans()->where('type','construction_plan')->first();
        $land_scape_plan = $projectLand->constructionLandplans()->where('type','land_scape_plan')->first();
        $forms = [];
        if(isset($land_scape_plan->start_date) && isset($construction_plan) && isset($construction_plan->start_date) ){
            $forms =['construction_plan'=>$construction_plan,'land_scape_plan'=>$land_scape_plan];
        }elseif(isset($construction_plan) && isset($construction_plan->start_date)){
            $forms = ['construction_plan'=>$construction_plan] ;
        }
        //Info For Sales Calculation

        $con_land_plan_info = [];
        if(@count($forms)){
            foreach($forms as $name => $plan){
                $area = $plan->builtup_area;
                $duration_months_in_years = $durationYears->years($projectLand->start_date,$plan->start_date,((($projectLand->duration)*12)-1),'years');
                $sensitivity = @$projectLand->sensitivity->$name ?? 0;

                //With Sensitivity
                $cost_per_unit = ($plan->cost_per_unit * (1+($plan->contingency_rate/100)))* (1+($sensitivity/100)) ;

                $years_percentages = $plan->saleableAreasAnnualRate()->where('type',$name)->get();
                $years_percentages = Arr::pluck($years_percentages,'rate','year');

                $annual_progression = $plan->annual_progression_rate;

                $con_land_plan_info[$name]= [
                    'area' => $area,
                    'cost_per_unit' => $cost_per_unit,
                    'years_percentages' => $years_percentages,
                    'annual_progression' => $annual_progression,
                    'con_land_plan' => $plan,
                    'duration_months_in_years'=>$duration_months_in_years
                ];
            }
        }
        //Sales Duration Results through the Duration

        $payment_array = [];
        $total_sales= [];
        $total_sales_as_dates= [];
        if(@count($con_land_plan_info) > 0 ){

            foreach($con_land_plan_info as $name_of_salesarea=> $con_land_data_plan){
                $total_sales[$name_of_salesarea] = 0;
                $sales_values =  array();
                $counter = 0;
                $inflation = 0;
                $interval  = 0;
                $con_land_plan = $con_land_data_plan['con_land_plan'];

                foreach($con_land_data_plan['duration_months_in_years'] as $year => $months){
                $month_count_per_year =  @array_count_values($months)[1];
                    $salesarea_per_month = ($con_land_data_plan['cost_per_unit']*(@$con_land_data_plan['years_percentages'][$year]/100)*$con_land_data_plan['area'])/$month_count_per_year ;
                    $annual_progression = $con_land_data_plan['annual_progression']/100;

                    array_walk($months, function($value,$date) use (&$total_sales_as_dates,&$payment_array,$name_of_salesarea,$con_land_plan,&$sales_values,&$counter,$annual_progression,&$inflation,&$interval,$salesarea_per_month) {
                        if($value == 1){

                            if($counter == 0){
                                $inflation = 1;
                            }else{
                                if($counter%12 == 0){
                                    $interval  = $counter/12;
                                    $inflation = pow((1+$annual_progression),($interval));
                                }
                            }

                            $amount = $salesarea_per_month*$inflation;

                            $sales_values[$date] =  $amount;
                            $total_sales_as_dates[$name_of_salesarea][$date]=  $amount;
                            $custom =  $this->customPayment($date,$amount,$con_land_plan);
                            $payment_array[$name_of_salesarea][$date] = $custom;
                            $counter++;
                        }
                    });

                }
                $total_sales[$name_of_salesarea] += array_sum($sales_values);

            }
        }

        $total_payment_final =[];
        if(@count($payment_array) > 0 ){
            foreach($payment_array as $name => $payment_of_each_sales){
                foreach( $payment_of_each_sales as $date => $payment){
                    foreach($payment as $date => $amount){
                        if(isset($total_payment_final[$date])){
                            $total_payment_final[$date] += $amount;
                        }else{
                            $total_payment_final[$date] = $amount;
                        }
                    }
                }

            }
        }
        array_multisort(array_map('strtotime',array_keys($total_payment_final)),SORT_ASC, $total_payment_final);
        $total_areas = ($projectLand->residential??0) +( $projectLand->commercial??0 )+ ($projectLand->administrative??0) + ($projectLand->medical??0);
        $total_avg = 0;
        if($total_areas != 0 ){
            $total_avg =  (@$total_sales['construction_plan']+(isset($land_scape_plan->start_date)  ? @$total_sales['land_scape_plan'] : 0) ) / $total_areas;
        }
        if(@count($total_sales) == 0) {
            $total_sales['construction_plan'] =0;
            $total_sales['land_scape_plan'] =0;
        }
        return ['totals' =>$total_sales, 'total_payment'=>$total_payment_final,'total_avg'=>$total_avg,'total_sales_in_dates' => $total_sales_as_dates];
    }
    public function customPayment($start_date,$amount,$payment_plan)
    {

        $customs=[
            0=>['percentage'=>$payment_plan->down_payment,'collect_day'=>0],
            1=>['percentage'=>$payment_plan->balance_rate_one,'collect_day'=>$payment_plan->balance_one_due_in],
            2=>['percentage'=>$payment_plan->balance_rate_two,'collect_day'=>$payment_plan->balance_two_due_in],
        ];

        $payment = [];

            // $cost = $month->quantity*$month->cost_per_unit;
            foreach ($customs as $key => $custom) {
                $custom_months = $this->daysToMonths($custom['collect_day']) ;

                $date3 = date("d-m-Y",strtotime(date("Y-m-d", strtotime($start_date)) . " +$custom_months month"));

                $cost_payment = ($amount/100)*$custom['percentage'];
                if (isset($payment[$date3])) {
                    $payment[$date3] += $cost_payment;
                }else{
                    $payment[$date3] = $cost_payment;
                }
            }

        return $payment;
    }
    public function projectLand($projectLand,$selling_dates)
    {

        $land_cost = $projectLand->land_cost;
        $start_date = $projectLand->start_date;

        return  $this->installmentWithInterest($land_cost,$start_date,$projectLand,'array') ;
    }

    public function installmentWithInterest($cost,$starting_date,$projectLand,$result)
    {
        $installment_distributions =[];


        $down_payment_two_month = 0;
        $down_payment_two = 0;
        $grace_period = $projectLand->grace_period;

        $down_payment = $projectLand->down_payment;
        $balance_rate = $projectLand->balance_rate;
        $interest_rate = $projectLand->interest_rate;
        $installment_count = $projectLand->installment_count;
        $balance_rate_interval = $projectLand->balance_rate_interval;

        $interval_num = $this->installmentCountPerYear($balance_rate_interval);
        //the total duration for the entire cycle
        $total_duration = ($interval_num * $installment_count);

        //the start date of the loan according for the selected project
        $installment_with_interest_start_date = date('d-m-Y',strtotime($starting_date));
        //loan amount
        $installment_with_interest_amount = $cost;


            //for both the installment and interest intervals if its monthly the num wil be 1 ,quarterly the number will be 3 semiAnnually will be 6

            $InstallmentIntervalNum = $this->intervalNumber($balance_rate_interval);
            $InterestIntervalNum =$InstallmentIntervalNum;
            //Equation of Calculating the installment_amount
            if ($total_duration == 0) {
            	$installment_amount = 0;
            }elseif ($balance_rate_interval == 'monthly') {
                $installment_amount =($cost/($total_duration))*($balance_rate /100);
            }elseif ($balance_rate_interval == 'quarterly') {
                $installment_amount =($cost/(($total_duration/12)*4))*($balance_rate /100);
            }elseif ($balance_rate_interval == 'semi-annually') {
                $installment_amount =($cost/(($total_duration/12)*2))*($balance_rate /100);
            }elseif($balance_rate_interval == "annually"){
                $installment_amount =($cost/(($total_duration/12)*1))*($balance_rate /100);
            }else{
                $installment_amount =0;
            }

            $margin_borrowing_rate = $interest_rate;
            $interest_percent = $margin_borrowing_rate;


            $interest_per_interval = 0;
            $interest_payment = 0;
            $total_interest_payment = 0;
            $total_installment = 0;
            $conter = 1;
            $end_payment=0;
            $interest_amount=0;
            $current_interest_percent =0;
            $final_duration = $total_duration+(($grace_period !=0 && $grace_period !==null) ? ($grace_period-1) : 0);
            // the loan distributions rows
            for ($month=0; $month <= $final_duration; $month++) {
                //date
                $installment_with_interest_date = date("d-m-Y",strtotime(date("d-m-Y", strtotime($installment_with_interest_start_date)) . " +$month  month")) ;

                //if there id an updated borrowing rate update the interest_percent
                $total_due = $installment_with_interest_amount;
                if ($month == 0 && $down_payment != 0) {
                    $installment = $cost * ($down_payment/100);

                } elseif ($down_payment == 0 || $month > 0 ){
                    // month #num of days
                    $month_num_days = cal_days_in_month(CAL_GREGORIAN,date('m',strtotime($installment_with_interest_date)),date('Y',strtotime($installment_with_interest_date)));

                    // $interest_percent = $interest_percent ;

                    $current_interest_percent = (($interest_percent/365)*$month_num_days)/100;

                    $interest_amount = ($current_interest_percent) * $installment_with_interest_amount ;
                    $interest_per_interval += $interest_amount;
                    //in the garace period the instalmment will be equal to 0
                    // also the installment will equal 0 if the month is not in the interval
                    $total_due = $installment_with_interest_amount+$interest_amount;
                    if ($grace_period > $month || !is_int($conter / $InstallmentIntervalNum) ) {
                        $installment = 0;
                    }else{
                        $installment = $installment_amount;
                    }



                }
                    if ($InterestIntervalNum != 0 && is_int($conter / $InterestIntervalNum) ) {
                        $interest_payment = $interest_per_interval;
                        $end_payment = $total_due - $interest_payment - $installment;

                        $interest_per_interval = 0;

                    }else{
                        $interest_payment = 0;
                        $end_payment = $total_due - $interest_payment - $installment;

                    }
                //ARRAY
                if ($month == 0 || $month == $down_payment_two_month || $month > $down_payment_two_month) {
                    $installment_distributions [$month]['month'] = $month;
                    $installment_distributions [$month]['date'] =  $installment_with_interest_date;
                    $installment_distributions [$month]['loan_amount'] = $installment_with_interest_amount;
                    $installment_distributions [$month]['interest_percent'] = $current_interest_percent*100;
                    $installment_distributions [$month]['interest_amount'] = $interest_amount ;
                    $installment_distributions [$month]['total_due'] = $total_due ;
                    $installment_distributions [$month]['interest_payment'] = $interest_payment ;
                    $installment_distributions [$month]['variable_installment'] = $installment ;
                    $installment_distributions [$month]['fixed_installment'] = 0;
                    $installment_distributions [$month]['end_payment'] = $end_payment ;
                    $installment_distributions [$month]['down_payment_cost'] =  $installment+$interest_amount;

                    $total_interest_payment += $interest_payment;
                    $total_installment += $installment;

                    $installment_with_interest_amount = $end_payment ;

                }
                if ($down_payment == 0 || $month > 0  ){
                    $conter++;
                }

                // $conter++;
            }

            return $installment_distributions;
    }
    public function generalExpenses($projectLand,$total_duration,$last_operating_date)
    {
        $total_expenses=[];
        $counter = 0;
        $general_expenses = @$projectLand->expensesPlan->monthly_general_expenses;
        $expenses_annual_progression = @$projectLand->expensesPlan->expenses_annual_progression/100;
        foreach($total_duration as $year => $months){

            array_walk($months, function($value,$date) use (&$general_expenses,$expenses_annual_progression,&$total_expenses,&$counter,$last_operating_date){
                if (strtotime($last_operating_date) >= strtotime($date) ) {
                    if($value == 1){
                        if($counter%12 == 0 && $counter != 0){
                            $general_expenses = $general_expenses * (1+$expenses_annual_progression);
                        }
                        $total_expenses[$date] =$general_expenses;
                        $counter++;
                    }
                }
            });
        }
        // dd($total_expenses);
        return $total_expenses ;
    }
    public function irr($monthly_net_cash_flow,$projectLand)
    {
        $free_cash = [];
        $counter = 1;
        $valuation_counter = 1;
        $annual_free_cash = 0;
        $total_number_of_rows = count($monthly_net_cash_flow);
        $discount_rate = @$projectLand->return_rate/100;
        foreach($monthly_net_cash_flow as $date=>$amount){
            if ($total_number_of_rows == $counter) {
                $annual_free_cash += $amount;
                $free_cash[$date]['annual_free_cash'] = $annual_free_cash;
                $free_cash[$date]['discounted_annual_free_cash'] = $annual_free_cash/(pow((1+$discount_rate), $valuation_counter));
                // $valuation_counter++;
                $annual_free_cash = 0;
            }elseif (($counter%12) == 0) {
                $annual_free_cash += $amount;
                $free_cash[$date]['annual_free_cash'] = $annual_free_cash;
                $free_cash[$date]['discounted_annual_free_cash'] = $annual_free_cash/(pow((1+$discount_rate), $valuation_counter));
                $valuation_counter++;
                $annual_free_cash = 0;
            }elseif (($counter%12) != 0) {
                $annual_free_cash += $amount;
            }
            $counter++;
        }
            $net_present_value = array_sum(array_column($free_cash,'discounted_annual_free_cash'));

            $free_cash_final_array = [];
            $annual_free_cash_array = [];
            $counter = 1 ;
            foreach($free_cash as $key=>$data){

                $date = date('M-Y',strtotime($key));
                $discount_factor = pow((1+$discount_rate), $counter );
                $free_cash_final_array[$date]['annual_free_cash'] = !isset($data['annual_free_cash']) ?0 :  number_format($data['annual_free_cash'] ,0) ;
                $annual_free_cash_array[$counter] = !isset($data['annual_free_cash']) ?0 :  $data['annual_free_cash'] ;
                $free_cash_final_array[$date]['discount_factor'] = number_format($discount_factor ,3) ;
                $free_cash_final_array[$date]['discounted_annual_free_cash'] = !isset($data['discounted_annual_free_cash']) ?0 :  number_format($data['discounted_annual_free_cash'] ,0);
                $counter++;

            }
                // function getResult($array,$discountRate){
                //     foreach($array as $K => $V){
                //         $discountFactor=pow((1+($discountRate)),$K);
                //             // echo $discountRate."<br>";
                //         if($discountFactor<>0){
                //             $result[$K]=$V/$discountFactor;
                //         }
                //     }
                //     return array_sum($result);
                // }
                // function getResult2($m,$discount_rate,$net_present_value){
                //     if(min($m)>=0){return "No IRR"; }
                //     elseif(array_sum($m) == 0){ return 0; }
                //     elseif(array_sum($m) < 0){return "No IRR";}
                //     else{
                //         // if(max($m)<0){return "No IRR ( All Free Cash Flow Is Negative)";}
                //         $dis_rate = $discount_rate*100;
                //         // dd($dis_rate);
                //         // if ($net_present_value > 0) {
                //         for($a=0; $a<=20; $a=$a+0.0001){
                //             // dd($m);
                //             $result = getResult($m,$a);
                //             //echo $a. "-" .$result."<br>";

                //             if($result<0 && $a==0){
                //                 // var_dump("D");
                //                 return "Negative IRR";
                //             }elseif($result<0){

                //                 // var_dump("A");
                //                 if ($a==0 && $result<0) {
                //                     for($b=($a-0.0000001); $b<=$a; $b=$b-0.00000001){
                //                         $result2 = getResult($m,$b);
                //                         // echo "**".$b. "-" .$result2."<br>";
                //                         if($result2>=0){
                //                             // var_dump("B");
                //                             for($c=($b-0.00000001); $c<=$b; $c=$c-0.000000001){
                //                                 $result3 = getResult($m,$c);
                //                                 // echo "**".$c. "-" .$result3."<br>";
                //                                 if($result3>=0){
                //                                     // var_dump("c");
                //                                     if ( $c<= -1) {
                //                                         return "No IRR - IRR Is More Than -100%";
                //                                     }else{
                //                                         return number_format($c*100,2);
                //                                     }
                //                                 }
                //                             }
                //                         }
                //                     }
                //                 }else{
                //                     for($b=($a-0.001); $b<=$a; $b=$b+0.0001){
                //                         $result2 = getResult($m,$b);
                //                         // echo "**".$b. "-" .$result2."<br>";
                //                         if($result2<=0){
                //                             // var_dump("B");
                //                             for($c=($b-0.0001); $c<=$b; $c=$c+0.00001){
                //                                 $result3 = getResult($m,$c);
                //                                 // echo "**".$c. "-" .$result3."<br>";
                //                                 if($result3<=0){
                //                                     // var_dump("c");
                //                                     return number_format($c*100,2);
                //                                 }
                //                             }
                //                         }
                //                     }
                //                 }
                //             }
                //         }
                //     }
                // }
                // $irr = getResult2($annual_free_cash_array,$discount_rate,$net_present_value);


                function  checkIfArrayAllIsAllPositive(array $array)
                {
                        $positiveNumbers = array_filter($array , function($val){
                        return $val >= 0 ;
                    });
                    return count($positiveNumbers) == count($array) ;
                }

                function  checkIfArrayAllIsAllNegative(array $array)
                {
                    $negativeNumbers = array_filter($array , function($val){
                        return $val <= 0 ;
                    });
                    return count($negativeNumbers) == count($array) ;
                }

                function calculateIrr($annual_free_cash_array ,$discount_rate,$net_present_value,$calculatedPercentage = null , $numberOfIteration = 1)
                {
                    $yearsAndFreeCash =$annual_free_cash_array;


                    if($numberOfIteration == 1 && (checkIfArrayAllIsAllNegative($yearsAndFreeCash) || checkIfArrayAllIsAllPositive($yearsAndFreeCash)  ) )
                    {
                        return 'No IRR';
                    }


                    $percentage = $calculatedPercentage ?: $discount_rate   ;
                    $discountFactor = [];
                    $npv = [];
                    foreach($yearsAndFreeCash as $year=>$freshCash)
                    {

                        $discountFactor[$year] = pow( 1  +  $percentage , $year)  ;
                        $npv[$year] = $freshCash / $discountFactor[$year] ;
                    }

                    $npv_sum = array_sum($npv)  ;

                    // var_dump($numberOfIteration .'   =>   '.$calculatedPercentage .'   ==============       ' .$npv_sum);
                    if($numberOfIteration == 750000 )
                    {

                       return $calculatedPercentage ;
                    }

                    // need to make $npv_sum = 0 by changing  $percentage  to get irr
                    // logger( $npv_sum > $npv_sum * 0.00001 || $npv_sum < $npv_sum * -0.00001);
                    if($net_present_value >= 0){
                        while( (  !($npv_sum <= $net_present_value * 0.000001 )  ))
                        {
                            if($npv_sum > 0)
                            {
                                $irr = $percentage  + 0.00001 ;
                                return calculateIrr($annual_free_cash_array,$discount_rate,$net_present_value ,$irr , ++$numberOfIteration);
                            }
                        }
                    }elseif($net_present_value < 0){
                        while( (  !($npv_sum >= $net_present_value * -0.000001 )  ))
                       {
                            if($npv_sum < 0){
                               $irr = $percentage - 0.00001 ;
                               return calculateIrr($annual_free_cash_array,$discount_rate,$net_present_value ,$irr , ++$numberOfIteration) ;
                           }


                       }
                    }

                    return $calculatedPercentage ;



                }




                $irr = calculateIrr($annual_free_cash_array ,$discount_rate ,$net_present_value ,$calculatedPercentage = null , $numberOfIteration = 1);


                if(is_numeric($irr)){
                    $irr = $irr*100;
                }



                if ($irr > 1000) {
                    $irr = +1000;
                }
                if ($irr == null) {
                    $irr = "No IRR";
                }
            return ['irr' => $irr,'net_present_value'=>$net_present_value];
    }
    public static function finalTotal($array,$type_of_keys ='dates')
    {
        $final = [];
        if ($array !== null) {

            array_walk_recursive($array, function ($item, $key) use (&$final) {
                if (is_numeric($item)) {

                    $final[$key] = isset($final[$key]) ?  $item + $final[$key] : $item;
                }
            });
        }

        $type_of_keys == 'dates' ? array_multisort(array_map('strtotime', array_keys($final)), SORT_ASC, $final) : '';
        return $final;
    }
}
