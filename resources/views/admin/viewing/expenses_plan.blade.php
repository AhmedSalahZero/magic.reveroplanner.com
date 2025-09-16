@extends('layouts.view_layout')
@section('tab_content')
{{-- <a href="#">
    <h1 class="text-left"> {{__("Expenses Plan")}}</h1>
</a> --}}
{{-- <div class="col-12"> --}}
    {{-- <a href="{{ url()->previous() }}"  class="btn btn-danger">< {{__("Back")}}</a> --}}
    <div class="table-responsive">

        <table class="table table-hover text-center" style="width: 100%;">

            <thead>
                <tr class="tr-color">
                    <th class="tr-color">{{__('Description')}}</th>
                    <th class="tr-color">{{__('Value')}}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th colspan="2" class="share_header"> {{ __('Expenses Plan')  }}</th>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__('Marketing Campaign Cost Amount')}}</th>
                    <td class="h5 text-dark td-style">{{ number_format(@$expense->marketing_campain,0) ?? '-' }}</td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__('Monthly Marketing Expenses')}}  %</th>
                    <td class="h5 text-dark td-style">{{ number_format(@$expense->monthly_marketing_expensese,2) ?? '-' }} %</td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__('Sales Commission Rate')}}  %</th>
                    <td class="h5 text-dark td-style">{{ number_format(@$expense->sales_commission_rate,2) ?? '-' }} %</td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__('Sales Commission Payment Interval')}}</th>
                    <td class="h5 text-dark td-style">{{isset($expense->sales_commission_payment_interval ) ? __(ucfirst(@$expense->sales_commission_payment_interval)) : '-'}}</td>
                </tr>

                <tr class="tr-color">
                    <th class="tr-color">{{__('Monthly General Expenses Amount')}} </th>
                    <td class="h5 text-dark td-style">{{ number_format(@$expense->monthly_general_expenses,0) ?? '-' }}</td>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__('Expenses Annual Progression')}}  %</th>
                    <td class="h5 text-dark td-style">{{ number_format(@$expense->expenses_annual_progression,2) ?? '-' }} %</td>
                </tr>
            </tbody>
        </table>
    </div>
{{-- </div> --}}

@endsection
