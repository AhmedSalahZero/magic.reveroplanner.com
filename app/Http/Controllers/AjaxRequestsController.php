<?php

namespace App\Http\Controllers;

use App\City;
use Illuminate\Http\Request;
use App\State;
// use Illuminate\Support\Arr;
class AjaxRequestsController extends Controller
{
    // public function getCities(Request $request)
    // {
    //     $government = Government::findOrFail($request->id);

    //     $column = "city_name_".app()->getLocale();
    //     return Arr::pluck($government->cities,$column,'id');
    // }


    public function getStatus(Request $request)
    {
        $name = "name_".app()->getLocale();
        $states = State::where('country_id' , $request->country_id)->orderBy($name,"ASC")->get();
        return $states;
    }

    public function getCities(Request $request)
    {
        $name = "name_".app()->getLocale();
        $cities = City::where('state_id' , $request->state_id)->orderBy($name,"ASC")->get();
        return $cities;
    }
    public function getdate(Request $request)
    {
        $month = $request->month;
        $year = $request->year;
        $date = "01-".$month."-".$year;
        $duration = $request->duration != 0 ? ($request->duration*12)-1 : 0;
        $full_date 	= date("Y-m-01",strtotime($date));
        $view_date = date("m/Y",strtotime(date("Y-m-d", strtotime($date)) . " +$duration  month"));
        $end_date = date("Y-m-01",strtotime(date("Y-m-d", strtotime($date)) . " +$duration  month"));
        return ['full_date'=>$full_date,'view_date' =>$view_date,'end_date'=>$end_date] ;
    }
    public function endDate($date,$duration)
    {
        $duration = $duration != 0 ? ($duration*12)-1 : 0;
        $end_date = date("Y-m-01",strtotime(date("Y-m-d", strtotime($date)) . " +$duration  month"));

        return $end_date;
    }

}
