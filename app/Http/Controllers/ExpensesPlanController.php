<?php

namespace App\Http\Controllers;

use App\ExpensesPlan;
use App\Http\Requests\ExpensesPlanRequest;
use App\ProjectLand;
use App\Redirects\SalesPlansRedirects;
use Session;
use Illuminate\Http\Request;

class ExpensesPlanController extends Controller
{
    public function form(ProjectLand $projectLand)
    {
        $step_data =(new SalesPlansRedirects)->steps($projectLand,'ExpensesPlan');
        $plan =$projectLand->expensesPlan;
        return view('admin.expenses_plans',compact('projectLand','plan','step_data'));
    }

    public function formStore(ExpensesPlanRequest $request,ProjectLand $projectLand)
    {
        $result = $this->Validation($request,$projectLand);
        $expensesPlan = $projectLand->expensesPlan;
        if ($expensesPlan) {
            $expensesPlan->update($request->except('submit_button','_token'));
            Session::flash('success','Updated Successfully');

            ProjectLand::where('id', $projectLand->id)->update(['completed' => 1]);

        }else{
           $expensesPlan = ExpensesPlan::create($request->except('submit_button','_token'));

            ProjectLand::where('id', $projectLand->id)->update(['completed' => 1]);
            Session::flash('success','Updated Successfully');
        }
        if(isset($result['redirect_route'])){
            return $result['redirect_route'] ;
        }
        return redirect()->route('dashboard.form',[$projectLand->id]);

    }
    public function Validation($request,$data)
    {
         if($request->submit_button == "next" ){

            $validation['sales_commission_payment_interval'] = $request->sales_commission_rate > 0 && $request->sales_commission_rate != null ?  'required' : '';

            $this->validate($request,@$validation);
        }elseif ($request->submit_button == "save") {
            return ['redirect_route' => redirect()->route('main.project.page',[$data->id])];
        }

    }
}
