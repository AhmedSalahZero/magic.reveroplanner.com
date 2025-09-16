@extends('layouts.app')

@section('content')

<div class="col-10 offset-1">
    <h1 class="d-flex justify-content-between steps-span">
        <span><a href="{{ url()->previous() }}" style="color: white">
                < {{__("Back")}}</a></span>
        <span>{{ __('Step ') . $step_data['place_num'] .'/'. $step_data['count'] }}</span>
    </h1>
    <h1 class="bread-crumbs">
        {{ __("REVERO") }} > {{$projectLand->name}} > {{ __($step_data['route_name'])}}
    </h1>
    <Div class="ProjectList">

        <?php
            $expensesPlan = [];
            $annual_rate =[];
            $expensesPlan['marketing_campain'] = isset($plan['marketing_campain']) ? $plan['marketing_campain'] : old('marketing_campain');
            $expensesPlan['monthly_marketing_expensese'] = isset($plan['monthly_marketing_expensese']) ? $plan['monthly_marketing_expensese'] : old('monthly_marketing_expensese');
            $expensesPlan['sales_commission_rate'] = isset($plan['sales_commission_rate']) ? $plan['sales_commission_rate'] : old('sales_commission_rate');
            $expensesPlan['sales_commission_payment_interval'] = isset($plan['sales_commission_payment_interval']) ? $plan['sales_commission_payment_interval'] : old('sales_commission_payment_interval');
            $expensesPlan['monthly_general_expenses'] = isset($plan['monthly_general_expenses']) ? $plan['monthly_general_expenses'] : old('monthly_general_expenses');
            $expensesPlan['expenses_annual_progression'] = isset($plan['expenses_annual_progression']) ? $plan['expenses_annual_progression'] : old('expenses_annual_progression');


        ?>

        <form action="{{route('ExpensesPlan.store.form',['projectLand'=>$projectLand])}}" method="POST">
            {{ csrf_field() }}
            <div class="col-12 alert alert-info text-center">
                <span class="green_bold_underline">{{__('Fill If Any Or Click Next')}}</span>
            </div>
            <div class="projectItem">
                {{ __('Expenses Plan') . __(' - If Any') }}
            </div>
            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
            <input type="hidden" name="project_land_id" value="{{ $projectLand->id }}">


            <div class="formItem">
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="marketing_campain">{{__("Marketing Campaign Cost Amount")}}</label>
                        <input type="number" name="marketing_campain" placeholder="{{__("Marketing Campaign Cost Amount")}}" value="{{@$expensesPlan['marketing_campain']}}" class="form-control @error('marketing_campain') is-invalid @enderror" id="marketing_campain">
                        @error('marketing_campain')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="monthly_marketing_expensese">{{__('Monthly Marketing Expenses')}} %</label>
                        <input type="number" name="monthly_marketing_expensese" step="any" value="{{@$expensesPlan['monthly_marketing_expensese']}}" placeholder="{{__('Monthly Marketing Expenses')}}" class="form-control @error('monthly_marketing_expensese') is-invalid @enderror" id="monthly_marketing_expensese">
                        @error('monthly_marketing_expensese')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="sales_commission_rate">{{__("Sales Commission Rate")}} %</label>
                        <input type="number" step="any" name="sales_commission_rate" value="{{@$expensesPlan['sales_commission_rate']}}" placeholder="{{__("Sales Commission Rate")}}" class="form-control @error('sales_commission_rate') is-invalid @enderror" id="sales_commission_rate">
                        @error('sales_commission_rate')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <div class="form-group">
                            <label for="sales_commission_payment_interval">{{__('Sales Commission Payment Interval')}}</label>
                            <select class="form-control @error('sales_commission_payment_interval') is-invalid @enderror" name="sales_commission_payment_interval" id="sales_commission_payment_interval">
                                <option value=""> {{__('Select')}} </option>
                                <option value="monthly" {{@$expensesPlan['sales_commission_payment_interval'] == 'monthly'? 'selected':'' }}> {{__('Monthly')}} </option>
                                <option value="quarterly" {{@$expensesPlan['sales_commission_payment_interval'] == 'quarterly'? 'selected':'' }}> {{__('Quarterly')}} </option>
                                {{-- <option value="semi-annually" {{@$expensesPlan['sales_commission_payment_interval'] == 'semi-annually'? 'selected':'' }}> Semi-Annually </option>
                                <option value="annually" {{@$expensesPlan['sales_commission_payment_interval'] == 'annually'? 'selected':'' }}> Annually </option> --}}
                            </select>
                            @error('sales_commission_payment_interval')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{$message}}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="monthly_general_expenses">{{__('Monthly General Expenses Amount')}}</label>
                        <input type="number" name="monthly_general_expenses" placeholder="{{__('Monthly General Expenses Amount')}}" value="{{@$expensesPlan['monthly_general_expenses']}}" class="form-control @error('monthly_general_expenses') is-invalid @enderror" id="monthly_general_expenses">
                        @error('monthly_general_expenses')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="expenses_annual_progression">{{__('Expenses Annual Progression')}} %</label>
                        <input type="number" name="expenses_annual_progression" value="{{@$expensesPlan['expenses_annual_progression']}}" placeholder="{{__('Expenses Annual Progression')}}" class="form-control @error('expenses_annual_progression') is-invalid @enderror" id="expenses_annual_progression">
                        @error('expenses_annual_progression')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="col-12 alert alert-info text-center">
                <span class="green_bold_underline">{{__('Click (Next) to calculate the results')}}</span>
            </div>
            <button type="submit" class="btn btn-rev float-right" name="submit_button" value="next">{{__('Next')}}</button>
            <button type="submit" class="btn btn-rev float-right main-page-button" name="submit_button" value="save">{{__('Save & Go To Main Page')}}</button>

        </form>
    </Div>
</div>
<div class="clearfix"></div>
@endsection
