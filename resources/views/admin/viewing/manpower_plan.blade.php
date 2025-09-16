@extends('layouts.view_layout')
@section('tab_content')
{{-- <a href="#">
    <h1 class="text-left"> {{__("Manpower Plan")}}</h1>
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
                    <th colspan="2" class="share_header"> {{ __('Salaries Plan')  }}</th>
                </tr>
                <tr class="tr-color">
                    <th class="tr-color">{{__('Salaries Annual Increase %')}}</th>
                    <td class="h5 text-dark td-style">{{ $manPower->salaries_annual_increase ?? '-' }} %</td>
                </tr>

                {{-- Salaries Expenses --}}
                @foreach ($expenses_array as $expense_name => $field_name)
                    <tr>
                        <th colspan="2" class="share_header">  {{ __(ucwords(str_replace('_',' ',$expense_name)))  }}</th>
                    </tr>

                    @foreach ($years as $num => $data)
                        <?php $count_name = array_key_first($data) ; $year = $data[$count_name];?>
                        <?php $year_format = date('y',strtotime('01-01-'.$year)); ?>
                        @if ($count_name != "first" )

                            <?php $rate_name = $field_name.'_'.$count_name."_rate"?>
                            <tr class="tr-color">
                                <th class="tr-color">{{__('Capacity Increase Rate % Yr-').$year_format}}</th>
                                <td class="h5 text-dark td-style">{{$manPower->$rate_name ?? '-'}} %</td>
                            </tr>
                        @endif
                        <?php $capacity_name = $field_name.'_'.$count_name."_capacity"?>
                        <tr class="tr-color">
                            <th class="tr-color">{{__('Monthly Salaries Year ').$year_format}}</th>
                            <td class="h5 text-dark td-style">{{number_format($manPower->$capacity_name,0) ?? '-'}} </td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
{{-- </div> --}}

@endsection
