@extends('layouts.app')

@section('content')

<?php
    $area_name =( $type == "construction_plan" ? "Built-Up": "Landscape");
    $name =( $type == "construction_plan" ? "Construction Plan": "Landscape");
    $planning_row = [];
    $annual_rate =[];
    $planning_row['builtup_area'] = isset($plan['builtup_area']) ? $plan['builtup_area'] : old('builtup_area');
    $planning_row['month'] = isset($plan['month']) ? $plan['month'] : old('month');
    $planning_row['year'] = isset($plan['year']) ? $plan['year'] : old('year');
    $planning_row['start_date'] = isset($plan['start_date']) ? $plan['start_date'] : old('start_date');
    $planning_row['cost_per_unit'] = isset($plan['cost_per_unit']) ? $plan['cost_per_unit'] : old('cost_per_unit');
    $planning_row['annual_progression_rate'] = isset($plan['annual_progression_rate']) ? $plan['annual_progression_rate'] : old('annual_progression_rate');
    $planning_row['contingency_rate'] = isset($plan['contingency_rate']) ? $plan['contingency_rate'] : old('contingency_rate');
    $planning_row['down_payment'] = isset($plan['down_payment']) ? $plan['down_payment'] : old('down_payment');
    $planning_row['balance_rate_one'] = isset($plan['balance_rate_one']) ? $plan['balance_rate_one'] : old('balance_rate_one');
    $planning_row['balance_one_due_in'] = isset($plan['balance_one_due_in']) ? $plan['balance_one_due_in'] : old('balance_one_due_in');
    $planning_row['balance_rate_two'] = isset($plan['balance_rate_two']) ? $plan['balance_rate_two'] : old('balance_rate_two');
    $planning_row['balance_two_due_in'] = isset($plan['balance_two_due_in']) ? $plan['balance_two_due_in'] : old('balance_two_due_in');
    if (isset($plan)) {
        $annual_rate =Illuminate\Support\Arr::pluck($plan->saleableAreasAnnualRateGet($type),'rate','year');
    }elseif (old() !== null) {
        $annual_rate =old('annual_rate');
    }
?>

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
        <form action="{{route('ConstructionLandScapePlan.store.form',['projectLand'=>$projectLand,'type'=>$type])}}" method="POST">
            {{ csrf_field() }}
            @if ($type == "land_scape_plan")
            <div class="col-12 alert alert-info text-center">
                <span class="green_bold_underline">{{__('Fill If Any Or Click Next')}}</span>
            </div>
            @endif
            <div class="projectItem">
                {{ __($name) .__( $type == "construction_plan" ? '' : ' - If Any' ) }}
            </div>
            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
            <input type="hidden" name="project_land_id" value="{{ $projectLand->id }}">
            <input type="hidden" name="type" value="{{ $type }}">

            <div class="formItem">


                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="builtup_area">{{__("Total " .$area_name." Area")}}<span class="red"> *</span></label>
                        <input type="number" name="builtup_area" placeholder="{{__("Total " .$area_name." Area")}}" value="{{@$planning_row['builtup_area']}}" class="form-control  @error('builtup_area') is-invalid @enderror" id="builtup_area">
                        @error('builtup_area')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <div class="offset-1 col-10">

                    <input type="hidden" name="start_date" value="{{@$planning_row['start_date']}}" class="form-control" id="start_date">
                    <div class="form-group">
                        <label for="month">{{__($name ." Start Month")}}<span class="red"> *</span></label>
                        <select name="month" id="month" class="form-control  @error('month') is-invalid @enderror">
                            <option value="">{{__('Select')}}</option>
                            <?php $month_num = date('d-m-y',strtotime('01-01-2020')); ?>
                            @for ($month = 00; $month < 12; $month++) <?php
                                    $month_name =  date("F",strtotime(date("d-m-y", strtotime($month_num)) . " +$month month"));

                                ?> <option value="{{ $month+1 }}" {{ @$planning_row['month'] == $month+1 ? 'selected' : ''}}>{{__($month_name)}}</option>
                                @endfor
                        </select>
                        @error('month')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <input type="hidden" name="project_start_date" value="{{$projectLand->start_date}}">
                    <input type="hidden" name="project_end_date" value="{{$project_end_date}}">
                    <div class="form-group">
                        <label for="year">{{__($name ." Start year")}}<span class="red"> *</span></label>
                        <select id="year" name="year" class="form-control @error('year') is-invalid @enderror ">
                            <option value="">{{__('Select')}}</option>
                            @for ($year = 2020; $year <= 2040; $year++) <option value="{{$year}}" {{ @$planning_row['year'] == $year ? 'selected' : ''}}>{{$year}}</option>
                                @endfor
                        </select>
                        @error('year')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror

                    </div>
                </div>
                <div class="offset-1 col-10">
                    @error('start_date')
                    <div class="alert alert-danger" role="alert">
                        {{$message}}
                    </div>
                    @enderror
                </div>
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="cost_per_unit">{{__("Average ".$name." Cost / Area Unit")}}<span class="red"> *</span></label>
                        <input type="number" name="cost_per_unit" value="{{@$planning_row['cost_per_unit']}}" placeholder="{{__("Average ".$name." Cost / Area Unit")}}" class="form-control @error('cost_per_unit') is-invalid @enderror" id="cost_per_unit">
                        @error('cost_per_unit')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="annual_progression_rate">{{__("Cost Annual Progression Rate")}} %</label>
                        <input type="number" step="any" name="annual_progression_rate" value="{{@$planning_row['annual_progression_rate']}}" placeholder="{{__("Cost Annual Progression Rate")}}" class="form-control" id="annual_progression_rate">
                    </div>
                </div>
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="contingency_rate">{{__('Contingency Rate')}} %</label>
                        <input type="number" step="any" placeholder="{{__('Contingency Rate')}}" name="contingency_rate" value="{{@$planning_row['contingency_rate']}}" class="form-control @error('contingency_rate') is-invalid @enderror" id="contingency_rate">
                        @error('contingency_rate')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="projectItem">
                {{__($name .' Annual Execution')}}<span class="red"> *</span>
            </div>
            <div class="formItem">
                <div class="offset-1 col-10">
                    @error('total_percentage')
                    <div class="alert alert-danger" role="alert">
                        {{$message}}
                    </div>
                    @enderror
                </div>
                @foreach ($years as $year)
                <div class="offset-1 col-10">
                    <div class="form-group">
                        @php
                        $rate = null ;
                        if(isset($annual_rate[$year]) && $annual_rate[$year] != 0){
                        $rate = $annual_rate[$year] ;
                        }
                        elseif(isset(old('annual_rate')[$year])){
                        $rate = old('annual_rate')[$year] ;
                        }


                        @endphp
                        <label for="annual_rate{{ $year }}">{{__("Year") . ' '. $year}} ( % )</label>
                        <input type="number" name="annual_rate[{{ $year }}]" data-year="{{ $year }}" value="{{ $rate }}" placeholder="{{__("Enter Percentage")}}" class="form-control year-rate" id="annual_rate{{ $year }}">
                    </div>
                </div>
                @endforeach
                <div class="offset-1 col-10">
                    <span class="green_bold_underline">{{"* ".__('Total Percentages Must Equal 100%')}}</span>
                </div>
            </div>

            <div class="projectItem">
                {{__('Payment Plan')}}<span class="red"> *</span>
            </div>
            <div class="formItem">
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="down_payment">{{__('Down Payment')}} %<span class="red"> *</span></label>
                        <input type="number" step="any" class="form-control @error('down_payment') is-invalid @enderror" name="down_payment" value="{{@$planning_row['down_payment']}}" placeholder="{{__('Down Payment')}}" id="down_payment">
                        @error('down_payment')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                {{-- Rate 1 --}}
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="balance_rate_one">{{__('Remaining Balance Rate One')}} %</label>
                        <input type="number" step="any" name="balance_rate_one" value="{{@$planning_row['balance_rate_one']}}" placeholder="{{__('Balance Rate 1')}}" class="form-control  @error('balance_rate_one') is-invalid @enderror" id="balance_rate_one">
                        @error('balance_rate_one')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="balance_one_due_in">{{__('Due In (Days)')}}</label>

                        <select class="form-control  @error('balance_one_due_in') is-invalid @enderror" name="balance_one_due_in" id="balance_one_due_in">
                            <option selected value="">{{__('Select')}}</option>
                            <option value="0" {{@$planning_row['balance_one_due_in'] == '0'   ?'selected' : '' }}>0</option>
                            <option value="15" {{@$planning_row['balance_one_due_in'] == '15'  ?'selected' : '' }}>15</option>
                            <option value="30" {{@$planning_row['balance_one_due_in'] == '30'  ?'selected' : '' }}>30</option>
                            <option value="45" {{@$planning_row['balance_one_due_in'] == '45'  ?'selected' : '' }}>45</option>
                            <option value="60" {{@$planning_row['balance_one_due_in'] == '60'  ?'selected' : '' }}>60</option>
                            <option value="75" {{@$planning_row['balance_one_due_in'] == '75'  ?'selected' : '' }}>75</option>
                            <option value="90" {{@$planning_row['balance_one_due_in'] == '90'  ?'selected' : '' }}>90</option>
                            <option value="120" {{@$planning_row['balance_one_due_in'] == '120' ?'selected' : '' }}>120</option>
                            <option value="150" {{@$planning_row['balance_one_due_in'] == '150' ?'selected' : '' }}>150</option>
                            <option value="180" {{@$planning_row['balance_one_due_in'] == '180' ?'selected' : '' }}>180</option>
                        </select>
                        @error('balance_one_due_in')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                {{-- Rate 2 --}}
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="balance_rate_two">{{__('Remaining Balance Rate Two')}} %</label>
                        <input type="number" readonly step="any" name="balance_rate_two" value="{{@$planning_row['balance_rate_two']}}" placeholder="{{__('Balance Rate 1')}}" class="form-control @error('balance_rate_two') is-invalid @enderror" id="balance_rate_two">
                        @error('balance_rate_two')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="balance_two_due_in">{{__('Due In (Days)')}}</label>
                        {{-- <input type="number" name="balance_two_due_in" value="{{@$planning_row['balance_two_due_in']}}" placeholder="{{__('Due In Days')}}" class="form-control @error('balance_two_due_in') is-invalid @enderror" id="balance_two_due_in"> --}}
                        <select class="form-control  @error('balance_two_due_in') is-invalid @enderror" name="balance_two_due_in" id="balance_two_due_in">
                            <option selected value="">{{__('Select')}}</option>
                            <option value="0" {{@$planning_row['balance_two_due_in'] == '0'   ?'selected' : '' }}>0</option>
                            <option value="15" {{@$planning_row['balance_two_due_in'] == '15'  ?'selected' : '' }}>15</option>
                            <option value="30" {{@$planning_row['balance_two_due_in'] == '30'  ?'selected' : '' }}>30</option>
                            <option value="45" {{@$planning_row['balance_two_due_in'] == '45'  ?'selected' : '' }}>45</option>
                            <option value="60" {{@$planning_row['balance_two_due_in'] == '60'  ?'selected' : '' }}>60</option>
                            <option value="75" {{@$planning_row['balance_two_due_in'] == '75'  ?'selected' : '' }}>75</option>
                            <option value="90" {{@$planning_row['balance_two_due_in'] == '90'  ?'selected' : '' }}>90</option>
                            <option value="120" {{@$planning_row['balance_two_due_in'] == '120' ?'selected' : '' }}>120</option>
                            <option value="150" {{@$planning_row['balance_two_due_in'] == '150' ?'selected' : '' }}>150</option>
                            <option value="180" {{@$planning_row['balance_two_due_in'] == '180' ?'selected' : '' }}>180</option>
                        </select>
                        @error('balance_two_due_in')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
            </div>
            {{-- @if($type == "land_scape_plan") --}}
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
@section('script')
<script>
    $('#duration,#month,#year').on('keyup change', function() {

        var month = $('#month').val();
        var year = $('#year').val();
        if (month != '' && year != '') {
            date = year + "-" + month + "-01";
            $('#start_date').val(date);
        }
    });
    if ("{{@$planning_row->year}}" != "") {
        yersRate("{{@$planning_row->year}}");
    }
    //year-rate
    $('#year').on('change', function() {
        var year = $(this).val();
        yersRate(year);
    });
    //year
    function yersRate(year) {
        $('.year-rate').each(function(indexInArray, valueOfElement) {
            current_year = $(this).data('year');
            if (current_year < year) {
                valueOfElement.value = '';
                $(this).attr('readonly', 'readonly');
            }
        });

    }
    // Down Payment
    $('#down_payment,#balance_rate_one').on('change', function() {
        var down_payment = $('#down_payment').val();
        var balance_rate_one = $('#balance_rate_one').val();
        if (down_payment > 100) {
            $('#down_payment').val(100);
            $('#balance_rate_one').val(0);
            $('#balance_rate_two').val(0);
        } else if (balance_rate_one > 100) {
            $('#down_payment').val(0);
            $('#balance_rate_one').val(100);
            $('#balance_rate_two').val(0);
        } else {
            var Max_Nubmer_Annual_Collection = 100 - (parseFloat(down_payment));
            document.getElementById("balance_rate_one").max = Max_Nubmer_Annual_Collection;

            if (balance_rate_one == '') {
                balance_rate_one = 0
            }
            $('#balance_rate_two').val(100 - (parseFloat(down_payment) + parseFloat(balance_rate_one)));
        }
    });

</script>
@endsection
