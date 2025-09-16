@extends('layouts.app')

@section('content')

<div class="col-10 offset-1">


    <h1 class="d-flex justify-content-between steps-span ">
        <span><a href="{{ url()->previous() }}" style="color: white">< {{__("Back")}}</a></span>
        <span>{{ __('Sensitivity')}}</span>
    </h1>
    <h1  class="bread-crumbs" >
        {{ __("REVERO") }}    >     {{$projectLand->name}} > {{__("Sensitivity")}}
    </h1>
    <Div class="ProjectList">
        <?php
            $sensitivity = [];
            $annual_rate =[];
            if (isset($plan)) {
                $sensitivity =$plan;

            }elseif (old() !== null) {
                $sensitivity = old();
            }
        ?>

        <form  action="{{route('sensitivity.store.form',['projectLand'=>$projectLand])}}" method="POST">
            {{ csrf_field() }}

            <div class="projectItem" >
               {{ __('Sensitivity') }}
            </div>
            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}" >
            <input type="hidden" name="project_land_id" value="{{ $projectLand->id }}" >


            <div class="formItem">
                <div class="col-12">
                    @foreach ($sales_forms as $item)
                        <?php
                            $selling_price = @$projectLand->plans()->where('type', $item)->first()->selling_price;
                        ?>
                        <div class="row">
                            <div class="col-8">
                                <div class="form-group">
                                    <label for="marketing_campain">{{__(ucwords($item)." Price Per Area Unit")}}</label>
                                    <input type="text" placeholder="{{__(ucwords($item)." Price Per Area Unit")}}" disabled readonly value="{{number_format($selling_price,0)}}" class="form-control" id="marketing_campain">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label for="{{$item}}">{{__("Rate")}} % (+/-)</label>
                                    <input type="text" name="{{$item}}" placeholder="{{__("Rate")}}"  value="{{@$sensitivity[$item]}}" class="form-control" id="{{$item}}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <div class="row">
                        <div class="col-8">
                            <div class="form-group">
                                <label for="construction_plan_price">{{__("Construction Cost Per Unit")}}</label>
                                <input type="text" step="any" placeholder="{{__("Construction Cost Per Unit")}}" disabled readonly value="{{number_format($construction_plan,0)}}" class="form-control" id="construction_plan_price">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label for="construction_plan">{{__("Rate")}} % (+/-)</label>
                                <input type="number" step="any" name="construction_plan" placeholder="{{__("Rate")}}"  value="{{@$sensitivity['construction_plan']}}" class="form-control" id="construction_plan">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-8">
                            <div class="form-group">
                                <label for="lands">{{__("Landscape Cost Per Unit")}}</label>
                                <input type="text" placeholder="{{__("Landscape Cost Per Unit")}}" disabled readonly value="{{number_format($land_scape_plan,0)}}" class="form-control" id="lands">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label for="land_scape_plan">{{__("Rate")}} % (+/-)</label>
                                <input type="number" step="any" name="land_scape_plan" placeholder="{{__("Rate")}}"  value="{{@$sensitivity['land_scape_plan']}}" class="form-control" id="land_scape_plan">
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <button type="submit" class="btn btn-rev float-right">{{__('Next')}}</button>
            <a href="{{route('main.project.page',[$projectLand->id])}}" class="btn btn-rev float-right main-page-button">{{__('Go To Main Page')}}</a>
        </form>
    </Div>
</div>
<div class="clearfix"></div>
@endsection
