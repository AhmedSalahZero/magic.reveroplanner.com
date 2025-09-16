@extends('layouts.app')

@section('content')
{{-- <a href="#">
    <h1 class="text-left"> {{ $projectLand->name }} </h1>
</a> --}}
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

        <form action="{{route('projectLand.update',[$projectLand->id])}}" method="POST">
            {{ csrf_field() }}
            {{ method_field('PUT')}}
            <div class="projectItem">
                {{__('Project Info')}}
            </div>
            <div class="formItem">
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <div class="form-group">
                            <label for="name">{{__('Project Name')}} <span class="red">*</span></label>
                            <input type="text" class="form-control" step="any" name="name" value="{{$projectLand->name}}" placeholder="{{__('Name')}}" id="project_name">
                        </div>
                        <label for="month">{{__("Project Start Month")}} <span class="red">*</span></label>
                        <select name="month" id="month" class="form-control  @error('month') is-invalid @enderror">
                            <option value="">{{__('Select')}}</option>
                            <?php $month_num = date('d-m-y',strtotime('01-01-2020')); ?>
                            @for ($month = 0; $month < 12; $month++) <?php
                                    $month_name =  date("F",strtotime(date("d-m-y", strtotime($month_num)) . " +$month month"));
                                    $month_data = isset($projectLand->month) ? $projectLand->month :old('month');
                                ?> <option value="{{ $month+1 }}" {{  $month_data == $month+1 ? 'selected' : ''}}>{{__($month_name)}}</option>
                                @endfor
                        </select>
                        @error('month')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="col-12">
                        <span class="green_bold_underline">{{__('*Land buying date')}}</span>
                    </div>
                    <br>
                    <div class="form-group">
                        <label for="year">{{__("Project Start Year")}}
                            <span class="red">*</span></label>
                        <select id="year" name="year" class="form-control @error('year') is-invalid @enderror">
                            <option value="">{{__('Select')}}</option>
                            @for ($year = 2020; $year <= 2040; $year++) <?php
                                    $year_data = isset($projectLand->year) ? $projectLand->year :old('year');
                                ?> <option value="{{$year}}" {{ $year_data == $year ? 'selected' : ''}}>{{$year}}</option>
                                @endfor
                        </select>
                        @error('year')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <?php
                        $start_date_data = isset($projectLand->start_date) ? $projectLand->start_date :old('start_date');
                        $selling_start_date_data = isset($projectLand->selling_start_date) ? $projectLand->selling_start_date :old('selling_start_date');
                    ?>
                    <input type="hidden" name="start_date" id="start_date" value="{{$start_date_data}}">
                    <?php
                        $duration_data = isset($projectLand->duration) ? $projectLand->duration :old('duration');
                    ?>
                    <div class="form-group">
                        <label for="duration">{{__("Duration In Years")}}<span class="red"> *</span></label>
                        <select name="duration" id="duration" class="form-control  @error('duration') is-invalid @enderror">
                            <option value="">{{__('Select')}}</option>
                            <option value="1" {{ $duration_data == 1 ? 'selected' : ''}}>1</option>
                            <option value="2" {{ $duration_data == 2 ? 'selected' : ''}}>2</option>
                            <option value="3" {{ $duration_data == 3 ? 'selected' : ''}}>3</option>
                            <option value="4" {{ $duration_data == 4 ? 'selected' : ''}}>4</option>
                            <option value="5" {{ $duration_data == 5 ? 'selected' : ''}}>5</option>
                            <option value="6" {{ $duration_data == 6 ? 'selected' : ''}}>6</option>
                            <option value="7" {{ $duration_data == 7 ? 'selected' : ''}}>7</option>
                            <option value="8" {{ $duration_data == 8 ? 'selected' : ''}}>8</option>
                            <option value="9" {{ $duration_data == 9 ? 'selected' : ''}}>9</option>
                            <option value="10" {{ $duration_data == 10 ? 'selected' : ''}}>10</option>
                        </select>
                        @error('duration')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="end_date">{{__('Project End Date')}}</label>
                        <input type="Text" placeholder="mm/yyyy" readonly class="form-control" id="end_date">
                    </div>
                    <input type="hidden" name="end_date" id="full_end_date">
                    <div class="form-group">
                        <label for="selling_start_month">{{__("Selling Start Month")}}
                            <span class="red">*</span></label>
                        </label>
                        <select name="selling_start_month" id="selling_start_month" class="form-control @error('selling_start_month') is-invalid @enderror">
                            <option value="">{{__('Select')}}</option>
                            <?php $month_num = date('d-m-y',strtotime('01-01-2020')); ?>
                            @for ($month = 0; $month < 12; $month++) <?php
                                    $month_name =  date("F",strtotime(date("d-m-y", strtotime($month_num)) . " +$month month"));
                                    $selling_start_month_data = isset($projectLand->selling_start_month) ? $projectLand->selling_start_month :old('selling_start_month');
                                ?> <option value="{{ $month+1 }}" {{ $selling_start_month_data  == $month+1 ? 'selected' : ''}}>{{__($month_name)}}</option>
                                @endfor

                        </select>
                        @error('selling_start_month')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="selling_start_year">{{__("Selling Start Year")}}<span class="red"> *</span></label>
                        <select name="selling_start_year" id="selling_start_year" class="form-control @error('selling_start_year') is-invalid @enderror">
                            <option value="">{{__('Select')}}</option>
                            @for ($selling_start_year = 2020; $selling_start_year <= 2040; $selling_start_year++) <?php $selling_start_year_data = isset($projectLand->selling_start_year) ? $projectLand->selling_start_year :old('selling_start_year'); ?> <option value="{{$selling_start_year}}" {{ $selling_start_year_data == $selling_start_year ? 'selected' : ''}}>{{$selling_start_year}}</option>
                                @endfor
                        </select>
                        @error('selling_start_year')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <input type="hidden" name="selling_start_date" id="selling_start_date" value="{{$selling_start_date_data}}">
                    {{-- Validation --}}
                    @error('selling_start_date')
                    <div class="alert alert-danger" role="alert">
                        {{$message}}
                    </div>
                    @enderror

                    <?php
                        $city_id_data = isset($projectLand->city_id) ? $projectLand->city_id :old('city_id');
                        $state_id_data = isset($projectLand->state_id) ? $projectLand->state_id :old('state_id');
                        $country_id_data = isset($projectLand->country_id) ? $projectLand->country_id :old('country_id');
                        $return_rate_data = isset($projectLand->return_rate) ? $projectLand->return_rate :old('return_rate');
                        $taxes_rate_data = isset($projectLand->taxes_rate) ? $projectLand->taxes_rate :old('taxes_rate');
                        $land_area_data = isset($projectLand->land_area) ? $projectLand->land_area :old('land_area');
                        $land_cost_data = isset($projectLand->land_cost) ? $projectLand->land_cost :old('land_cost');
                        $design_drawing_cost_data = isset($projectLand->design_drawing_cost) ? $projectLand->design_drawing_cost :old('design_drawing_cost');

                        $offical_permissions_data = isset($projectLand->offical_permissions) ? $projectLand->offical_permissions :old('offical_permissions');
                        $down_payment_data = isset($projectLand->down_payment) ? $projectLand->down_payment :old('down_payment');
                        $balance_rate_data = isset($projectLand->balance_rate) ? $projectLand->balance_rate :old('balance_rate');
                        $installment_count_data = isset($projectLand->installment_count) ? $projectLand->installment_count :old('installment_count');
                        $grace_period_data = isset($projectLand->grace_period) ? $projectLand->grace_period :old('grace_period');
                        $balance_rate_interval_data = isset($projectLand->balance_rate_interval) ? $projectLand->balance_rate_interval :old('balance_rate_interval');
                        $balance_rate_interval_data = isset($projectLand->balance_rate_interval) ? $projectLand->balance_rate_interval :old('balance_rate_interval');
                        $balance_rate_interval_data = isset($projectLand->balance_rate_interval) ? $projectLand->balance_rate_interval :old('balance_rate_interval');
                        $balance_rate_interval_data = isset($projectLand->balance_rate_interval) ? $projectLand->balance_rate_interval :old('balance_rate_interval');
                        $interest_rate_data = isset($projectLand->interest_rate) ? $projectLand->interest_rate :old('interest_rate');
                        $residential_data = isset($projectLand->residential) ? $projectLand->residential :old('residential');
                        $commercial_data = isset($projectLand->commercial) ? $projectLand->commercial :old('commercial');
                        $administrative_data = isset($projectLand->administrative) ? $projectLand->administrative :old('administrative');
                        $medical_data = isset($projectLand->medical) ? $projectLand->medical :old('medical');
                    ?>
                    <div class="form-group">
                        <label for="country_id">{{__('Country')}}
                            <span class="red">*</span>
                        </label>
                        <select class="form-control @error('country_id') is-invalid @enderror" id="country_id" name="country_id">
                            <option value="">{{__("Select")}}</option>
                            @foreach($countries as $country)
                            <?php $name = "name_".app()->getLocale(); ?>
                            <option value="{{ $country->id }}" {{$country->id == $country_id_data ? 'selected' : ''}}>{{ $country->lang_name }}</option>
                            @endforeach
                        </select>
                        @error('country_id')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="state_id">{{__('City')}}
                        </label>
                        <select class="form-control @error('state_id') is-invalid @enderror" id="state_id" name="state_id">
                            <option value="">{{__("Select")}}</option>
                            @foreach($states as $state)
                            <?php
                                $name = "name_".app()->getLocale();
                            ?>
                            <option value="{{ $state->id }}" {{ $state->id == $state_id_data ? 'selected' : ''}}>{{ $state->$name }}</option>
                            @endforeach
                        </select>
                        @error('state_id')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="city">{{__('Region')}}
                        </label>
                        <select class="form-control @error('city_id') is-invalid @enderror" id="city" name="city_id">
                            <option value="">{{__("Select")}}
                            </option>
                            @foreach($cities as $city)
                            <?php $name = "name_".app()->getLocale(); ?>
                            <option value="{{ $city->id }}" {{ $city->id == $city_id_data ? 'selected' : ''}}>{{ $city->$name }}</option>
                            @endforeach
                        </select>
                        @error('city_id')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="taxes_rate">{{__('Corprate Tax Rate')}} %</label>
                        <input type="number" step="any" class="form-control" name="taxes_rate" value="{{$taxes_rate_data}}" placeholder="{{__('Corbrate Taxes Rate')}}" value="{{$projectLand->taxes_rate}}" id="taxes_rate">
                    </div>
                    <div class="form-group">
                        <label for="return_rate">{{__('Required Investment Return')}} %</label>
                        <input type="number" step="any" class="form-control" name="return_rate" value="{{$return_rate_data}}" placeholder="{{__('Required  Investment Of Return')}}" value="{{$projectLand->return_rate}}" id="return_rate">
                    </div>
                </div>
            </div>

            <div class="projectItem">
                {{__('Project Land & Permissions')}}
            </div>
            <div class="formItem">
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="exampleInputEmail1">{{__('Land Area')}}
                            <span class="red">*</span>

                        </label>
                        <input type="number" class="form-control @error('land_area') is-invalid @enderror" name="land_area" value="{{$land_area_data}}" id="land_area" placeholder="{{__('Land Area')}}" id="exampleInputEmail1">
                        @error('land_area')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword1">{{__('Land Cost')}} <span class="red">*</span></label>
                        <input type="number" class="form-control @error('land_cost') is-invalid @enderror" name="land_cost" value="{{$land_cost_data}}" id="land_cost" placeholder="{{__('Land Cost')}}">
                        @error('land_cost')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword1">{{__('Design & Drawing Cost')}}</label>
                        <input type="number" class="form-control @error('design_drawing_cost') is-invalid @enderror" name="design_drawing_cost" value="{{$design_drawing_cost_data}}" id="design_drawing_cost" placeholder="{{__('Design & Drawing Cost')}}">
                        @error('design_drawing_cost')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword1">{{__('Offical Permisions Cost')}}</label>
                        <input type="number" class="form-control @error('offical_permissions') is-invalid @enderror" name="offical_permissions" value="{{$offical_permissions_data}}" id="offical_permissions" placeholder="{{__('Offical Permisions Cost')}}">
                        @error('offical_permissions')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>

                </div>
            </div>
            <div class="projectItem">
                {{__('Land Payment')}}
            </div>
            <div class="formItem">
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="down_payment">{{__('Down Payment')}} % <span class="red">*</span></label>
                        <input type="number" class="form-control" step="any" name="down_payment" value="{{$down_payment_data}}" placeholder="{{__('Down Payment')}}" id="down_payment">
                    </div>
                    <div class="form-group">
                        <label for="balance_rate">{{__('Balance Rate')}} %</label>
                        <input type="number" readonly step="any" class="form-control" placeholder="{{__('Balance Rate')}}" name="balance_rate" id="balance_rate" value="{{$balance_rate_data}}">
                    </div>
                    <div class="form-group">
                        <label for="installment_count">{{__('Installment Count')}}
                            {{-- <span class="red">*</span> --}}
                        </label>
                        <input type="number" class="form-control @error('installment_count') is-invalid @enderror" min="0" placeholder="{{__('Installment Count')}}" name="installment_count" id="installment_count" value="{{$installment_count_data}}">
                        @error('installment_count')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword1">{{__('Installment Interval')}}</label>
                        <select class="form-control  @error('balance_rate_interval') is-invalid @enderror" name="balance_rate_interval">
                            <option value=""> {{__('Select')}} </option>
                            <option value="monthly" {{$balance_rate_interval_data == 'monthly'? 'selected':'' }}> {{__('Monthly')}} </option>
                            <option value="quarterly" {{$balance_rate_interval_data == 'quarterly'? 'selected':'' }}> {{__('Quarterly')}} </option>
                            <option value="semi-annually" {{$balance_rate_interval_data == 'semi-annually'? 'selected':'' }}> {{__('Semi-Annually')}} </option>
                            <option value="annually" {{$balance_rate_interval_data == 'annually'? 'selected':'' }}> {{__('Annually')}} </option>
                        </select>
                        @error('balance_rate_interval')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="grace_period">{{__('Grace Period - Months')}}
                            {{-- <span class="red">*</span> --}}
                        </label>
                        <input type="number" min="0" class="form-control @error('grace_period') is-invalid @enderror" placeholder="{{__('Grace Period - Months')}}" name="grace_period" id="grace_period" value="{{$grace_period_data}}">
                        @error('grace_period')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="interest_rate">{{__('Interest Rate')}} %</label>
                        <input type="number" class="form-control" min="0" placeholder="{{__('Interest Rate')}}" step="any" name="interest_rate" id="interest_rate" value="{{$interest_rate_data}}">
                    </div>
                </div>
            </div>
            <div class="projectItem">
                {{__('Project Mix & Use')}}
            </div>
            <div class="formItem">
                <div class="offset-1 col-10">
                    {{-- Validation --}}
                    @error('project_mix_use_validation')
                    <div class="alert alert-danger" role="alert">
                        {{$message}}
                    </div>
                    @enderror
                    <div class="form-group">
                        <label for="residential">{{__('Residential Saleable Area')}}</label>
                        <input type="number" class="form-control" name="residential" value="{{$residential_data}}" placeholder="{{__('Residential Saleable Area')}}" id="residential">
                    </div>
                    <div class="form-group">
                        <label for="commercial">{{__('Commercial Saleable Area')}}</label>
                        <input type="number" class="form-control" name="commercial" value="{{$commercial_data}}" placeholder="{{__('Commercial Saleable Area')}}" id="commercial">
                    </div>
                    <div class="form-group">
                        <label for="administrative">{{__('Administrative Saleable Area')}}</label>
                        <input type="number" class="form-control" name="administrative" value="{{$administrative_data}}" placeholder="{{__('Administrative Saleable Area')}}" id="administrative">
                    </div>
                    <div class="form-group">
                        <label for="medical">{{__('Medical Saleable Area')}}</label>
                        <input type="number" class="form-control" name="medical" value="{{$medical_data}}" placeholder="{{__('Medical Saleable Area')}}" id="medical">
                    </div>
                    <span class="green_bold_underline">{{"* ".__('You must fill at least one field')}}</span>
                </div>
            </div>
            <div class="col-12 alert alert-info text-center">
                <span class="green_bold_underline">{{__('Click (Next) to calculate the results')}}</span>
            </div>
            <button type="submit" class="btn btn-rev float-right" name="submit_button" value="next">{{__('Next')}}</button>
            {{-- @if($projectLand->completed==1) --}}
            <button type="submit" class="btn btn-rev float-right main-page-button" name="submit_button" value="save">{{__('Save & Go To Main Page')}}</button>
            {{-- <a href="{{route('main.project.page',[$projectLand->id])}}" class="btn btn-rev float-right main-page-button">{{__('Project Main Page')}}</a> --}}
            {{-- @endif --}}

        </form>
    </Div>
</div>
<div class="clearfix"></div>
@endsection
@section('script')
<script>
    // old end date
    if (("{{$duration_data}}" != "")) {
        var duration = $('#duration').val();
        var month = $('#month').val();
        var year = $('#year').val();
        if (month != '' && year != '') {
            getdate(duration, month, year, 'start_date', 'end_date');
        }
    }
    //  if the duration or start date Changed : CALL The Function [ end_date ] To Auto Calculate The End date From the Duration + The Start Date
    $('#duration,#month,#year').on('keyup change', function() {

        var duration = $('#duration').val();
        var month = $('#month').val();
        var year = $('#year').val();
        if (month != '' && year != '') {
            getdate(duration, month, year, 'start_date', 'end_date');
        }
    });
    $('#selling_start_month,#selling_start_year').on('keyup change', function() {
        var month = $('#selling_start_month').val();
        var year = $('#selling_start_year').val();
        if (month != '' && year != '') {
            getdate(0, month, year, 'selling_start_date');
        }
    });

    // Down Payment
    $('#down_payment').on('change', function() {
        var down_payment = $(this).val();
        if (down_payment > 100) {
            $(this).val(100);
            $('#balance_rate').val(0);
        } else {
            $('#balance_rate').val(100 - (parseFloat(down_payment)));
        }
    });

    //date
    function getdate(duration, month, year, hidden_input, view_input = null) {
        var data;
        $.ajax({
            type: 'GET'
            , data: {
                'duration': duration
                , 'month': month
                , 'year': year
            }
            , url: "{{ route('get.date')}}"
            , dataType: 'json'
            , accepts: 'application/json'
        }).done(function(data) {
            console.log(data);
            if (view_input != null) {
                $('#' + view_input).val(data.view_date);
                $('#full_end_date').val(data.end_date);
            }
            $('#' + hidden_input).val(data.full_date);
        });

    }

</script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    if ("{{$projectLand->country_id}}" == "") {
        if ("{{$country_id_data}}" != "") {
            getStatus("{{$country_id_data}}", "{{$state_id_data}}")
        }
        if ("{{$state_id_data}}" != "") {
            getCities("{{$state_id_data}}", "{{$city_id_data}}")
        }
    }
    $('#country_id').on('change', function() {
        var country_id = $(this).val();
        getStatus(country_id);
    });

    $('#state_id').on('change', function() {
        var state_id = $(this).val();
        getCities(state_id);
    });

    function getStatus($country_id, $state_id = null) {
        $.post("{{route('location.get.status')}}", {
            country_id: $country_id
        , }, function(data) {
            $.each(data, function(i, item) {
                let name = "{{$name}}";

                if (item.id == $state_id) {
                    $('#state_id').append('<option value="' + item.id + '" selected> ' + item[name]  + ' </option>');
                } else {
                    $('#state_id option:not(:first)').remove(i);
                    $('#city option:not(:first)').remove(i);
                    $('#state_id').append('<option value="' + item.id + '"> ' + item[name] + ' </option>');
                }
            });
        });
    };

    function getCities($state_id, $city_id = null) {
        $.post("{{route('location.get.cities')}}", {
            state_id: $state_id
        , }, function(data) {
            $.each(data, function(i, item) {
                let name = "{{$name}}";
                if (item.id == $city_id) {
                    
                    $('#city').append('<option value="' + item.id + '" selected> ' + item[name] + ' </option>');
                } else {
                    $('#city option:not(:first)').remove(i);
                    $('#city').append('<option value="' + item.id + '"> ' + item[name] + ' </option>');
                }
            });
        });
    };

</script>
@endsection
