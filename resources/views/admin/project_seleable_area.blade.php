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



        <?php
            $annual_rate = [];
            $salesplan['selling_price'] = isset($plan['selling_price']) ? $plan['selling_price'] : old('selling_price');
            $salesplan['annual_progression_rate'] = isset($plan['annual_progression_rate']) ? $plan['annual_progression_rate'] : old('annual_progression_rate');
            $salesplan['down_payment'] = isset($plan['down_payment']) ? $plan['down_payment'] : old('down_payment');
            $salesplan['annual_collection_rate'] = isset($plan['annual_collection_rate']) ? $plan['annual_collection_rate'] : old('annual_collection_rate');
            $salesplan['annual_collection_count'] = isset($plan['annual_collection_count']) ? $plan['annual_collection_count'] : old('annual_collection_count');
            $salesplan['installment_collection_rate'] = isset($plan['installment_collection_rate']) ? $plan['installment_collection_rate'] : old('installment_collection_rate');
            $salesplan['installment_collection_count'] = isset($plan['installment_collection_count']) ? $plan['installment_collection_count'] : old('installment_collection_count');
            $salesplan['installment_collection_interval'] = isset($plan['installment_collection_interval']) ? $plan['installment_collection_interval'] : old('installment_collection_interval');

            if (isset($plan)) {
                $annual_rate =Illuminate\Support\Arr::pluck($plan->saleableAreasAnnualRateGet($type),'rate','year');
            }elseif (old() !== null) {
                $annual_rate =old('annual_rate');
            }
        ?>
        <form action="{{route('projectSaleableArea.store.form',['projectLand'=>$projectLand,'type'=>$type])}}" method="POST">
            {{ csrf_field() }}

            <div class="projectItem">
                {{__(ucwords($type)." Saleable Area")}}
            </div>
            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
            <input type="hidden" name="project_land_id" value="{{ $projectLand->id }}">
            <input type="hidden" name="type" value="{{ $type }}">

            <div class="formItem">
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="selling_area">{{__(ucwords($type)." Saleable Area")}}</label>
                        <output readonly type="number" placeholder="{{__(ucwords($type)." Saleable Area")}}" class="form-control" id="selling_area">{{$projectLand->$type}}</output>
                    </div>
                </div>

                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="selling_price">{{__("Selling Price Per Area Unit")}}<span class="red"> *</span></label>
                        <input type="number" name="selling_price" value="{{@$salesplan['selling_price']}}" placeholder="{{__("Selling Price")}}" class="form-control" id="selling_price">
                    </div>
                </div>
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="annual_progression_rate">{{__("Annual Progression Rate")}} %</label>
                        <input type="number" name="annual_progression_rate" value="{{@$salesplan['annual_progression_rate']}}" placeholder="{{__("Annual Progression Rate")}}" class="form-control" id="annual_progression_rate">
                    </div>
                </div>
            </div>

            <div class="projectItem">
                {{__("Annual Sales Rate")}}<span class="red"> *</span>
            </div>


            <div class="formItem">
                <div class="offset-1 col-10">
                    @error('total_percentage')
                    <div class="alert alert-danger" role="alert">
                        {{$message}}
                    </div>
                    @enderror
                </div>
                <div class="offset-1 col-10">
                    <span class="green_bold_underline">{{"* ".__('Total Percentages Must Equal 100%')}}</span>
                </div>

                @foreach ($years as $year)
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="annual_rate{{ $year }}">{{__("Year") . ' '. $year}} ( % )</label>
                        <?php
                            $rate = 0 ;
                            if(isset($annual_rate[$year]) && $annual_rate[$year] != 0){
                                
                                $rate = $annual_rate[$year] ; 
                            }
                            elseif(old('annual_rate') && count(old('annual_rate')) && isset(old('annual_rate')[$year])){
                                $rate = old('annual_rate')[$year] ;
                            }
                            
                           
                            
                            ?>
                        <input type="number" step="any" name="annual_rate[{{ $year }}]" value="{{ $rate  }}" placeholder="{{__("Enter Percentage")}}" class="form-control @error('annual_rate.'.$year) is-invalid @enderror" id="annual_rate{{ $year }}">
                        @error('annual_rate.'.$year)
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>

                </div>
                @endforeach

            </div>
            <div class="projectItem">
                {{__('Collection Plan')}}<span class="red"> *</span>
            </div>
            <div class="formItem">
                <div class="offset-1 col-10">
                    @error('total_collection')
                    <div class="alert alert-danger" role="alert">
                        {{$message}}
                    </div>
                    @enderror
                </div>
                <div class="offset-1 col-10">
                    <div class="form-group">
                        <label for="down_payment">{{__('Down Payment')}} %<span class="red"> *</span></label>
                        <input type="number" step="any" class="form-control @error('down_payment') is-invalid @enderror" name="down_payment" value="{{@$salesplan['down_payment']}}" placeholder="{{__('Down Payment')}}" id="down_payment">
                        @error('down_payment')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="annual_collection_rate">{{__('Total Annual Collection')}} %</label>
                        <input type="number" step="any" class="form-control @error('annual_collection_rate') is-invalid @enderror" placeholder="{{__('Total Annual Collection')}}" name="annual_collection_rate" id="annual_collection_rate" value="{{@$salesplan['annual_collection_rate']}}" max="100">
                        @error('annual_collection_rate')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="annual_collection_count">{{__('Annual Count')}}</label>
                        <input type="number" class="form-control @error('annual_collection_count') is-invalid @enderror" min="0" placeholder="{{__('Annual Count')}}" name="annual_collection_count" id="annual_collection_count" value="{{@$salesplan['annual_collection_count']}}">
                        @error('annual_collection_count')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="installment_collection_rate">{{__('Total Installment Collection')}} %</label>
                        <input type="number" step="any" readonly class="form-control @error('installment_collection_rate') is-invalid @enderror" placeholder="{{__('Total Installment Collection')}}" name="installment_collection_rate" id="installment_collection_rate" value="{{@$salesplan['installment_collection_rate']}}">
                        @error('installment_collection_rate')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="installment_collection_count">{{__('Installment Count')}} </label>
                        <input type="number" class="form-control @error('installment_collection_count') is-invalid @enderror" min="0" placeholder="{{__('Installment Count')}}" name="installment_collection_count" id="installment_collection_count" value="{{@$salesplan['installment_collection_count']}}">
                        @error('installment_collection_count')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="installment_collection_interval">{{__('Installment Interval')}}</label>
                        <select class="form-control @error('installment_collection_interval') is-invalid @enderror" name="installment_collection_interval" id="installment_collection_interval">
                            <option value=""> {{__('Select')}} </option>
                            <option value="monthly" {{@$salesplan['installment_collection_interval'] == 'monthly'? 'selected':'' }}> {{__('Monthly')}} </option>
                            <option value="quarterly" {{@$salesplan['installment_collection_interval'] == 'quarterly'? 'selected':'' }}> {{__('Quarterly')}} </option>
                            <option value="semi-annually" {{@$salesplan['installment_collection_interval'] == 'semi-annually'? 'selected':'' }}> {{__('Semi-Annually')}} </option>
                            <option value="annually" {{@$salesplan['installment_collection_interval'] == 'annually'? 'selected':'' }}> {{__('Annually')}} </option>
                        </select>
                        @error('installment_collection_interval')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{$message}}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="offset-1 col-10">
                        <span class="green_bold_underline">{{"* ".__('Please Choose Installment Interval From Dropdown')}}</span>
                    </div>
                </div>
            </div>
            <div class="col-12 alert alert-info text-center">
                <span class="green_bold_underline">{{__('Click (Next) to calculate the results')}}</span>
            </div>
            <button type="submit" class="btn btn-rev float-right" name="submit_button" value="next">{{__('Next')}}</button>
            {{-- @if($projectLand->completed==1) --}}
            {{-- <a href="{{route('main.project.page',[$projectLand->id])}}" class="btn btn-rev float-right main-page-button">{{__('Project Main Page')}}</a> --}}
            {{-- @endif --}}
            <button type="submit" class="btn btn-rev float-right main-page-button" name="submit_button" value="save">{{__('Save & Go To Main Page')}}</button>


        </form>
    </Div>
</div>
<div class="clearfix"></div>
@endsection
@section('script')
<script>
    // Down Payment
    $('#down_payment,#annual_collection_rate').on('change', function() {
        var down_payment = $('#down_payment').val();
        var annual_collection_rate = $('#annual_collection_rate').val();

        if (down_payment > 100) {
            $('#down_payment').val(100);
            $('#annual_collection_rate').val(0);
            $('#installment_collection_rate').val(0);
        } else if (annual_collection_rate > 100) {
            $('#down_payment').val(0);
            $('#annual_collection_rate').val(100);
            $('#installment_collection_rate').val(0);

        } else {
            var Max_Nubmer_Annual_Collection = 100 - (parseFloat(down_payment));
            document.getElementById("annual_collection_rate").max = Max_Nubmer_Annual_Collection;

            // $('#annual_collection_rate').val(0);
            if (annual_collection_rate == '') {
                annual_collection_rate = 0;
            }
            $('#installment_collection_rate').val(100 - (parseFloat(down_payment) + parseFloat(annual_collection_rate)));
        }
    });

</script>
@endsection
