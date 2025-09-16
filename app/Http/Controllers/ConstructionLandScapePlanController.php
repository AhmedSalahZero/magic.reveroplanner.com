<?php

namespace App\Http\Controllers;

use App\ConstructionLandScapePlan;
use App\ProjectLand;
use Illuminate\Http\Request;
use Session;
use App\Http\Controllers\ProjectSaleableAreaController;
use App\Http\Requests\ConstructionLandScapePlanRequest;
use App\Redirects\SalesPlansRedirects;

class ConstructionLandScapePlanController extends Controller
{
    public function form(ProjectLand $projectLand,$type)
    {
        $step_data =(new SalesPlansRedirects)->steps($projectLand,$type);
        $years = $this->years($projectLand);
        $plan =$projectLand->constructionLandplans()->where('type',$type)->first();

        if($plan != null){
            $plan->month = date("m",strtotime($plan->start_date));
            $plan->year = date("Y",strtotime($plan->start_date));
        }
        $project_end_date = (new AjaxRequestsController)->endDate($projectLand->start_date,$projectLand->duration);
        return view('admin.construction_land_scape_plans',compact('type','projectLand','years','plan','project_end_date','step_data'));
    }
    public function years($projectLand)
    {
        $start_date = $projectLand->start_date;
        $duration = date("m", strtotime($start_date)) == 1 ?  $projectLand->duration : $projectLand->duration+1;
        $years = [];
        for ($year=0; $year < $duration ; $year++) {
            $date = date("Y",strtotime(date("Y-m-d", strtotime($start_date)) . "+$year  year"));
            $years[$year] = $date;

        }
        return $years;

    }
    public function formStore(Request $request,ProjectLand $projectLand,$type)
    {
        $result = $this->Validation($request,$projectLand);
        $constructionLandPlan = $projectLand->constructionLandplans()->where('type',$type)->first();
        // $request->year == null || $request->month == null ? null : $request['start_date'] = $request->year."-".$request->month."-01";
        if ($constructionLandPlan) {
            $constructionLandPlan->update($request->except('project_end_date','submit_button','month','year','annual_rate','_token','project_start_date'));
            Session::flash('success','Updated Successfully');
        }else{
           $constructionLandPlan = ConstructionLandScapePlan::create($request->except(['project_end_date','submit_button','month','year','annual_rate','_token','project_start_date']));
           Session::flash('success','Created Successfully');
        }
        $constructionLandPlan->saleableAreasAnnualRate()->where('type',$type)->delete();
        foreach ($request->annual_rate as $date => $rate) {
            $constructionLandPlan->saleableAreasAnnualRate()->create([
                'type' => $type,
                'year' =>$date,
                'rate' => $rate ?? 0
            ]);
        }
        if(isset($result['redirect_route'])){
            return $result['redirect_route'] ;
        }
        if($type == 'land_scape_plan'){
            return redirect()->route('ExpensesPlan.form',['projectLand'=>$projectLand]);
        }else{
            return redirect()->route('ConstructionLandScapePlan.form',['projectLand'=>$projectLand,'type'=>'land_scape_plan']);
        }

    }
    public function Validation($request,$data)
    {
         if($request->submit_button == "next" ){

            $project_start_date = request()->project_start_date;

            $total_annual_rate = array_sum(request()->annual_rate);

            $validation['builtup_area'] = request()->type == 'construction_plan' ? 'required|numeric|min:0' : '';
            $validation['month'] = request()->builtup_area != 0 && request()->builtup_area != null ? 'required' : '';
            $validation['year'] = request()->builtup_area != 0 && request()->builtup_area != null ? 'required' : '';

            $validation['start_date'] = "nullable|after_or_equal:".$project_start_date."|before_or_equal:".request()->project_end_date;

            $validation['cost_per_unit'] = request()->builtup_area != 0 && request()->builtup_area != null ? 'required|numeric|min:0' : 'nullable|numeric|min:0';
            $validation['down_payment'] = request()->builtup_area != 0 && request()->builtup_area != null ? 'required' : '';
            $validation['total_percentage'] =  request()->builtup_area != 0 && request()->builtup_area != null && $total_annual_rate != 100 ? 'required' : '';


            $this->validate($request,@$validation,[
                'total_percentage.required' => __('Total Percentages Must Equal 100%'),
                'builtup_area.required' =>  request()->type == 'construction_plan' ?  __("Total Built-Up Area Is Required And Must Be Greater Than Or Equal 0") : __('Total Landscape Area Is Required And Must Be Greater Than Or Equal 0'),
                'builtup_area.min' => request()->type == 'construction_plan' ? __("Total Built-Up Area Is Required And Must Be Greater Than Or Equal 0") : __('Total Landscape Area Is Required And Must Be Greater Than Or Equal 0'),
                'start_date.after_or_equal' =>app()->getLocale() =='en'? __('The start date must be after or equal to ') .date('m/Y',strtotime($project_start_date)) :  date('m/Y',strtotime($project_start_date)) .__('The start date must be after or equal to ') ,
                'start_date.before_or_equal' =>app()->getLocale() =='en'? __('The start date must be before or equal to ') .date('m/Y',strtotime(request()->project_end_date)):  date('m/Y',strtotime(request()->project_end_date)).__('The start date must be before or equal to ') ,

            ]);
        }elseif ($request->submit_button == "save") {
            return ['redirect_route' => redirect()->route('main.project.page',[$data->id])];
        }

    }
}
