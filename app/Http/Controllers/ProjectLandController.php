<?php

namespace App\Http\Controllers;

use App\Country;
use App\City;
use App\State;
use App\ProjectLand;
use App\Government;
use App\Http\Requests\ProjectLandRequest;
use Illuminate\Http\Request;
use App\Redirects\SalesPlansRedirects;
use Illuminate\Support\Facades\Session;

class ProjectLandController extends Controller
{

    public function store(Request $request)
    {


        ProjectLand::create([
            'name' => $request->name,
            'slug' => \Str::slug($request->name, '-'),
            'user_id' => auth()->user()->id,
        ]);
        Session::flash('success','Created Successfully');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\ProjectLand  $projectLand
     * @return \Illuminate\Http\Response
     */
    public function show(ProjectLand $projectLand)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\ProjectLand  $projectLand
     * @return \Illuminate\Http\Response
     */
    public function edit(ProjectLand $projectLand)
    {
        $step_data =(new SalesPlansRedirects)->steps($projectLand,'edit');
        $projectLand->month = isset($projectLand->start_date) ? date("m",strtotime($projectLand->start_date)) : null;
        $projectLand->year = isset($projectLand->start_date) ? date("Y",strtotime($projectLand->start_date)) : null;
        $projectLand->selling_start_month = isset($projectLand->selling_start_date) ? date("m",strtotime($projectLand->selling_start_date)) : null;
        $projectLand->selling_start_year = isset($projectLand->selling_start_date) ? date("Y",strtotime($projectLand->selling_start_date)) : null;

        $name = "name_".app()->getLocale();
        $countries = Country::orderBy($name,"ASC")->get();

        $states = State::where('country_id',$projectLand->country_id)->orderBy($name,"ASC")->get();
        $cities = City::where('state_id',$projectLand->state_id)->orderBy($name,"ASC")->get();
        return  view('admin.project_land',compact('projectLand','countries','states','cities','step_data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\ProjectLand  $projectLand
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ProjectLand $projectLand)
    {

        $result = $this->Validation($request,$projectLand);
        $request['grace_period'] = $request->grace_period ?? 0;
        $request['slug'] =  \Str::slug($request->name, '-');
        $projectLand->update($request->except(['end_date','month','year','selling_start_month','selling_start_year','submit_button','_token']));
        Session::flash('success','Created Successfully');
        if(isset($result['redirect_route'])){
            return $result['redirect_route'] ;
        }
        $route = (new SalesPlansRedirects)->redirectFun($projectLand);
        return  $route ;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\ProjectLand  $projectLand
     * @return \Illuminate\Http\Response
     */

    public function destroy(ProjectLand $projectLand)
    {
        $projectLand->delete();
        return redirect()->back();
    }
    public function Validation($request,$data)
    {
         if($request->submit_button == "next" ){
            // $project_start_date = isset($request->start_date)? $request->start_date : null;
            $project_mix_use_validation = ($request->residential == null) && ($request->commercial == null) && ($request->administrative == null) && ($request->medical == null) ? 'required' : '';
                $validation['month'] = 'required';
                $validation['year'] = 'required';
                $validation['country_id'] = 'required';
                $validation['duration'] = 'required';
                $validation['selling_start_month'] ='required';
                $validation['selling_start_year'] ='required';
                $validation['land_area'] ='required';
                $validation['land_cost'] ='required';
                $validation['installment_count'] = $request->balance_rate > 0 ? "required|numeric|min:1" : "";


                $validation['balance_rate_interval'] = $request->balance_rate > 0 ? "required" : "";
                if(isset($request->start_date) && isset($request->month)&& isset($request->year) && isset($request->duration)){
                    $validation['selling_start_date'] = "after_or_equal:".$request->start_date."|before_or_equal:".$request->end_date ;
                }
                $validation['project_mix_use_validation'] = $project_mix_use_validation;

            $this->validate($request,@$validation,[
                'project_mix_use_validation.required' => __('You must fill at least one field'),
                'selling_start_date.after_or_equal' =>app()->getLocale() =='en'? __('The selling start date must be after or equal to ') .date('m/Y',strtotime($request->start_date)) :  date('m/Y',strtotime($request->start_date)) .__('The selling start date must be after or equal to ') ,
                'selling_start_date.before_or_equal' =>app()->getLocale() =='en'? __('The selling start date must be before or equal to ') .date('m/Y',strtotime($request->end_date)) :  date('m/Y',strtotime($request->end_date)) .__('The selling start date must be before or equal to ') ,

                ]);
        }elseif ($request->submit_button == "save") {
            return ['redirect_route' => redirect()->route('main.project.page',[$data->id])];
        }

    }
}
