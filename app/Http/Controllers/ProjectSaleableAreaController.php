<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectSaleableAreaRequest;
use App\ProjectSaleableArea;
use App\ProjectLand;
use App\Redirects\SalesPlansRedirects;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ProjectSaleableAreaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function form(ProjectLand $projectLand,$type)
    {
        $step_data =(new SalesPlansRedirects)->steps($projectLand,$type);
        $years = $this->years($projectLand);
        $plan =null;

        if($projectLand->$type != null ){
            $plan = $projectLand->plans()->where('type',$type)->first();
        }
        return view('admin.project_seleable_area',compact('type','projectLand','years','plan','step_data'));
    }

    public function years($projectLand)
    {
        $start_date = $projectLand->start_date;
        $duration = date("m", strtotime($start_date)) == 1 ?  $projectLand->duration : $projectLand->duration+1;
        $years = [];
        for ($year=0; $year < $duration ; $year++) {

            $date = date("Y",strtotime(date("Y-m-d", strtotime($start_date)) . "+$year  year"));
            $selling_year = strtotime(date("Y",strtotime($projectLand->selling_start_date)));
            $current_year = strtotime($date);
            if($selling_year <= $current_year){
                $years[$year] = $date;
            }
        }

        return $years;

    }


    public function formStore(Request $request,ProjectLand $projectLand,$type)
    {
        $result = $this->Validation($request,$projectLand);
        $projectSaleableArea = $projectLand->plans()->where('type',$type)->first();
        if ($projectSaleableArea) {
            $projectSaleableArea->update($request->except('submit_button','annual_rate','_token'),['type',$type]);
        }else{
           $projectSaleableArea = ProjectSaleableArea::create($request->except(['submit_button','annual_rate','_token']));
        }

        $projectSaleableArea->saleableAreasAnnualRate()->where('type',$type)->delete();
        foreach ($request->annual_rate as $year => $rate) {
            $projectSaleableArea->saleableAreasAnnualRate()->create([
                'type' => $type,
                'year' =>$year,
                'rate' => $rate ?? 0
            ]);
        }
        Session::flash('success','Created Successfully');
        if(isset($result['redirect_route'])){
            return $result['redirect_route'] ;
        }
        $sales_forms = (new SalesPlansRedirects)->salesForms($projectLand);
        if (false !== $found = array_search($type,$sales_forms)) {
           if(isset($sales_forms[$found+1])){
            $type = $sales_forms[$found+1];
            return redirect()->route('projectSaleableArea.form',['projectLand'=>$projectLand,'type'=>$type]);
           }else{
            return  redirect()->route('ConstructionLandScapePlan.form',['projectLand'=>$projectLand,'type'=>'construction_plan']);
           }
        }



    }



    public function Validation($request,$data)
    {
         if($request->submit_button == "next" ){
            $total_annual_rate = array_sum($request->annual_rate);
            $total_collection = $request->down_payment + $request->annual_collection_rate + $request->installment_collection_rate ;

                $validation['selling_price'] = 'required|numeric|min:0';
                $validation['annual_progression_rate'] = 'nullable|numeric';
                $validation['down_payment'] = 'required';
                $validation['installment_collection_rate'] = 'required|numeric';
                $validation['installment_collection_count']= $request->installment_collection_rate > 0 && $request->installment_collection_rate != null ? 'required_unless:down_payment,100' : '';
                $validation['annual_collection_count']= $request->annual_collection_rate >0 && $request->annual_collection_rate !=null ? 'required_unless:down_payment,100|numeric|min:1' : '';
                $validation['total_percentage'] = $total_annual_rate != 100 ? 'required' : '';
                $validation['total_collection'] = $total_collection != 100 ? 'required' : '';
                $validation['installment_collection_interval'] = $request->installment_collection_rate > 0 && $request->installment_collection_rate != null ? 'required_unless:down_payment,100' : '';

            $this->validate($request,@$validation,[
                'total_percentage.required' => __('Total Percentages Must Equal 100%'),
                'total_collection.required' => __('Total Percentages of [ Down Payment & Total Annual Collection & Total Installment Collection ] Must Equal 100%'),
            ]);
        }elseif ($request->submit_button == "save") {
            return ['redirect_route' => redirect()->route('main.project.page',[$data->id])];
        }

    }

}
